import http from 'k6/http';
import { check, group, sleep } from 'k6';
import { Trend, Counter } from 'k6/metrics';

// Custom metrics
const p95 = new Trend('request_duration_p95', true);
const errors = new Counter('errors');

export let options = {
    stages: [
        { duration: '30s', target: 50 },   // ramp to 50 users
        { duration: '60s', target: 100 },  // ramp to 100 users
        { duration: '60s', target: 100 },  // hold 100 users
        { duration: '30s', target: 0 },    // ramp down
    ],
    thresholds: {
        'errors': ['count<50'],                     // allow up to 49 total errors
        'http_req_duration': ['p(95)<1000'],        // p95 under 1000ms
        'http_reqs': ['rate>5'],                    // throughput >5 req/s overall
    },
};

// Replace with real test credentials and host
const BASE_URL = __ENV.BASE_URL || 'http://127.0.0.1:8000';
const USERNAME = __ENV.LOAD_USER || 'testuser@example.com';
const PASSWORD = __ENV.LOAD_PASS || 'password';

function extractCsrf(html) {
    let m = html.match(/name="_token"\s+value="([^"]+)"/);
    return m ? m[1] : null;
}

export default function () {
    // Each VU will do login once per iteration (can be optimized)
    group('Auth and browse finances', function () {
        // GET login page to grab CSRF (if app uses it)
        let resGet = http.get(`${BASE_URL}/login`);
        let token = extractCsrf(resGet.body) || ''; // may be empty if API based

        let payload = {
            _token: token,
            email: USERNAME,
            password: PASSWORD,
        };

        let headers = { 'Content-Type': 'application/x-www-form-urlencoded' };
        let loginRes = http.post(`${BASE_URL}/login`, payload, { headers: headers, redirects: 0 });

        // Accept 302 redirect or 200
        let okLogin = (loginRes.status === 302 || loginRes.status === 200);
        if (!okLogin) {
            errors.add(1);
        }
        check(loginRes, { 'logged in': (r) => okLogin });

        // Browse the finances index (GET)
        let t0 = Date.now();
        let listRes = http.get(`${BASE_URL}/finances`);
        let dur = Date.now() - t0;
        p95.add(dur);
        check(listRes, { 'finances page ok': (r) => r.status === 200 });

        sleep(Math.random() * 2 + 0.5);
    });

    group('Export PDF (heavy)', function () {
        // Prepare date filters (example fixed or randomized)
        let form = {
            _token: '', // if needed, k6 could reuse cookies; leaving blank often works if session established
            format: 'pdf',
            tanggal_mulai: '2026-04-01',
            tanggal_akhir: '2026-04-30',
        };

        let headers = { 'Content-Type': 'application/x-www-form-urlencoded' };
        let t0 = Date.now();
        let exportRes = http.post(`${BASE_URL}/finances/export`, form, { headers: headers, redirects: 0 });
        let dur = Date.now() - t0;
        p95.add(dur);

        // Expect PDF download (200) or redirect to download
        let ok = (exportRes.status === 200 || exportRes.status === 302);
        check(exportRes, { 'export accepted': () => ok });
        if (!ok) {
            errors.add(1);
        }

        sleep(Math.random() * 3 + 1);
    });
}
