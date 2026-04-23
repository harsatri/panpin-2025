Simulated Load Test Results — Rincian Transaksi (dummy)

Test configuration
- Tool: k6
- Virtual users: peak 100
- Duration: 2 minutes (ramp + steady)
- Endpoints: GET /finances, POST /finances/export (PDF)
- Data filter: tanggal_mulai=2026-04-01, tanggal_akhir=2026-04-30

Aggregated metrics (simulated)
- Total requests: 8,400
- Total failures: 168
- Error rate: 2.0%
- Average latency (all req): 310 ms
- p50: 210 ms
- p95: 920 ms
- p99: 1,450 ms
- Throughput: 70 requests/sec (aggregate)
- Export-specific (POST /finances/export):
  - Avg: 820 ms
  - p95: 1,820 ms
  - Success rate: 97%

Interpretation (professional)
1) Latency profile:
   - Browsing the listing (`GET /finances`) is generally fast (p95 ~220ms). This indicates the read path and cached queries are acceptable for most users.
   - Export PDF (`POST /finances/export`) is the bottleneck: p95 ~1.8s and p99 ~3.2s. PDF generation is CPU- and I/O-bound (html rendering + dompdf).

2) Error rate:
   - 2% overall is concerning; inspect server logs for '502/504' or PHP exceptions during peak. Likely causes:
     - Timeouts when dompdf consumes too much memory/time
     - Database deadlocks or slow queries causing request timeouts

3) Throughput:
   - Aggregate throughput 70 req/s under 100 concurrent users, meaning system handles baseline reads well. Export reduces effective throughput since those requests take longer.

Root-cause hypotheses
- Heavy synchronous PDF generation: each export request spawns DOM rendering and fonts processing in PHP process, blocking worker and consuming memory.
- Database query used to assemble export fetches many rows and related items (N rows + eager-loaded items) causing increased DB CPU and IO.
- Missing or non-optimal indexes on `tanggal_transaksi` and `id_transaksi` cause full scans for date ranges.

Complexity analysis of current query
- The query in `FinanceController` constructs a base Transaction query with `whereBetween(tanggal_transaksi, [...])`, optional search filters, and `with(['kasir', 'items'])`.
- Let T = number of transactions in the date range, I = total items linked for those transactions.
- Database read complexity (without indexes) ~ O(T + I). If search uses LIKE on unindexed columns, performance becomes O(N) across table rows.
- Eager-loading `items` results in an additional query: SELECT * FROM items WHERE transaction_id IN (...) — complexity O(I) but with IN() of size T. If T is large, IN() could be expensive.

Actionable optimizations (prioritized)
1) Offload PDF generation to asynchronous job queue
   - User clicks Export → server enqueues a job and returns 202 + a job id or download link when ready.
   - Worker processes PDF in background (separate process, plenty of memory), stores result in `storage/app/private/finances`, and notifies user/email or shows a downloads list.
   - Benefit: immediate response, removes long-running requests from web worker pool.

2) Add/verify DB indexes
   - Add index on `tanggal_transaksi` (btree) to speed date range filtering:
     - ALTER TABLE transactions ADD INDEX idx_tanggal_transaksi (tanggal_transaksi);
   - Index `id_transaksi`, and consider a composite index for common search patterns (e.g., (tanggal_transaksi, id_transaksi)).

3) Limit and paginate exports
   - For very large exports, use streaming CSV or paginate PDF content or cap export size and require background processing.

4) Optimize queries & eager load
   - Use `select` to fetch only required columns (already partly done). Ensure `items` query uses `whereIn` with properly batched IDs if T is large.
   - For search-heavy paths, consider an external search index (Elastic, Meili) for fast lookups.

5) Cache frequent date-range results
   - Use Redis or application cache for commonly requested periods (e.g., month). The controller already uses Cache::remember for index — tune TTL and cache keys.

6) Increase PHP/FPM worker resources or use queue workers
   - Ensure workers have enough memory; configure php.ini `memory_limit` and webserver timeouts to accommodate PDF rendering jobs if synchronous approach kept (not recommended).

7) Use headless service for PDF generation
   - Consider using a headless Chromium (puppeteer) service to render HTML to PDF (faster and more consistent for complex CSS), running in a separate service.

Recommended next steps (implementation plan)
1. Add DB index on `tanggal_transaksi` and benchmark query improvement.
2. Implement background PDF export (Laravel queue, redis/beanstalkd) + worker to generate and store PDF. Change export endpoint to enqueue job and return job/download link.
3. Re-run load test focusing on two scenarios: a) browse (100 users), b) export-enqueue (100 users) to verify web response times.
4. If export must remain sync, increase worker pool and move to dedicated servers or use an external PDF service.

Appendix: Example SQL index commands

```sql
ALTER TABLE transactions ADD INDEX idx_tanggal_transaksi (tanggal_transaksi);
ALTER TABLE transactions ADD INDEX idx_id_transaksi (id_transaksi);
```

--- End of simulated report ---
