Load test for Finance pages (Rincian Transaksi)

Overview
- Tool: k6 (https://k6.io) — lightweight load testing in JS
- Scripts: `k6_finance_test.js` targets the finances index and export endpoints.
- Goals: simulate 100 concurrent users, measure p95 latency, error rate, throughput.

How to run
1. Install k6 on your machine (https://k6.io/docs/getting-started/installation)
2. From project root run:

```bash
k6 run tests/load/k6_finance_test.js --vus 100 --duration 2m -e BASE_URL="http://127.0.0.1:8000" -e LOAD_USER="user@example.com" -e LOAD_PASS="secret"
```

Notes about authentication
- The script performs a form login by GET /login and POST /login. Set `LOAD_USER`/`LOAD_PASS` to valid test credentials.
- If your setup uses CSRF tokens or different field names, edit `k6_finance_test.js` accordingly.

Interpreting results
- p95 (95th percentile) shows how slow the slowest 5% of requests are — focus on reducing p95.
- Error rate should be near 0; thresholds in script allow small number of errors during ramp.
- Throughput (req/s) is printed by k6; for export-heavy workloads, expect lower throughput.

Suggested next steps (after running):
- If p95 for export > 1s, offload PDF generation to a queue/background job and return a download link when ready.
- Add DB indexes on `tanggal_transaksi` and searchable columns (e.g., `id_transaksi`, `nama_pelanggan`).
- Implement pagination and stream large tables instead of loading all at once.

Files created
- `tests/load/k6_finance_test.js` — k6 scenario
- `tests/load/README.md` — instructions
- `tests/load/simulated_results.md` — dummy sample results + analysis
