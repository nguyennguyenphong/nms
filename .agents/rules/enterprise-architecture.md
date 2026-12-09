---
description: Enterprise architecture, PostgreSQL boolean safety, and Inertia v3 performance rules for NMS.
---

# NMS Enterprise & PostgreSQL Rules

## 1. PostgreSQL Boolean Safety (CRITICAL)
- Local/production database is **PostgreSQL (`pgsql`)**, while Pest tests run on SQLite.
- In raw SQL (`selectRaw`, `whereRaw`, `CASE WHEN`), **NEVER** compare boolean columns to `0` or `1` (e.g., `is_approved = 0` fails with `SQLSTATE[42883]: operator does not exist: boolean = integer`).
- Always use standard SQL boolean literals: `= true` / `= false`.
- For date column comparisons that must pass on both PostgreSQL (`date`) and SQLite (`YYYY-MM-DD 00:00:00`), use `whereDate('col', $dateString)` instead of `where('col', $dateString)`, and use `insertOrIgnore` + fallback `update` for concurrent stat upserts.

## 2. Backend Enterprise Structure
- Keep HTTP Controllers thin (max 2–3 injected services; avoid injecting 10+ single-purpose UseCases into a controller when a cohesive Application Service can orchestrate them).
- Never call `->getAll()` to load entire tables into PHP memory just to count, sum, or group by date. Use SQL aggregate queries (`COUNT`, `SUM`, `limit`, date-bounded `where`).
- Deduplicate repeated aggregation/upload/bucketing logic into shared private helpers or services.
- Remove unused props/methods (e.g. dead data passed to Inertia/Blade views).
- Never delete replaced media files before DB commit succeeds: compute the target path, run `DB::transaction`, and delete old files inside `DB::afterCommit(...)`; clean up newly uploaded files in controller `catch` blocks, and reject any stored path containing `..` or lacking the `storage/` prefix.
- Never add a `require __DIR__.'/pages/<name>.php'` entry in `lang/{vi,en,zh}/admin.php` unless the target file exists in all three locales.

## 3. Frontend Inertia v3 & React Performance
- Use `Inertia::defer(..., '<group>')` for heavy analytics/tables/feeds and wrap them with `<Deferred data="..." fallback={<Skeleton animate />}>` + `React.lazy()` + `<Suspense>`.
- Extract shared UI shells and chart/table wrappers instead of duplicating JSX across sibling components.
- Drive repetitive cards/metrics from `useMemo` data arrays.
