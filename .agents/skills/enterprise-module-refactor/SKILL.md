---
name: enterprise-module-refactor
description: >-
  Use when refactoring or migrating an admin module (e.g. dashboard, temple-gallery)
  to enterprise standards with thin controllers, SQL aggregates, PostgreSQL boolean safety,
  Inertia v3 deferred props, lazy-loaded React components, and full verification.
---

# Enterprise Module Refactoring Workflow

## Steps

1. **Audit Backend**:
   - Identify fat controllers, redundant UseCases, `getAll()` in-memory loops, and duplicated upload/aggregation logic.
   - Consolidate into a cohesive Application Service under `app/Modules/Admin/Application/Services/<Module>/`.
   - Ensure all raw SQL boolean checks use `true`/`false` (PostgreSQL compatible).
   - Category/Module Requests: extend `AbstractCategoryRequest` (keep `min:5|max:255`, do not weaken to `min:3`), and call `$this->normalizeBooleanInputs([...])` in `prepareForValidation()` for multipart forms.
   - Media uploads: store via `RichEditorUploadService` (`storage/Y/m/d/...`), sync via `ModelMediaSyncService::dispatchSync()`, and ensure `DB::afterCommit` cleanup + orphan cleanup on failure.
2. **Audit Frontend**:
   - Check if the module is `legacy-blade` or already on Inertia v3 + React (`resources/js/pages/admin/<module>/`).
   - Extract shared components, eliminate duplicated JSX, wrap heavy views with `<Deferred>` + `lazy()` + `<Suspense>` + `<Skeleton animate />`.
   - Remove dead props and verify i18n keys across `lang/{vi,en,zh}/`.
   - Hierarchical selectors (`parent_id`): sort options by root tree and show `[Level X]` + `Badge` + parent breadcrumb so admins can distinguish hierarchy levels immediately.
   - UI consistency: use `<Input.Wrapper>` for custom dropzone/upload controls so label spacing matches Mantine inputs.
3. **Verify**:
   - Format PHP: `vendor/bin/pint --format agent <modified_php_files>`
   - Run i18n sync/check: `npm run i18n:generate && npm run i18n:check`
   - Run Pest tests: `php artisan test --compact <relevant_tests>` (include `AssertableInertia` coverage for `index`, `create`, `show`, `delete`).
   - Run TypeScript & ESLint/Vite checks: `npx tsc --noEmit`, `npx eslint <modified_js_dir> && npm run build`.
