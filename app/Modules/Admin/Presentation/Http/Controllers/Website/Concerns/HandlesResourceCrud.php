<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait HandlesResourceCrud
{
    /**
     * @param  array<string, string>  $sortColumnMap
     * @param  array<int, int>  $perPageOptions
     * @return array{
     *     search: ?string,
     *     sortBy: string,
     *     sortDir: string,
     *     perPage: int,
     *     sort_by: string,
     *     sort_dir: string,
     *     per_page: int,
     *     page: int
     * }
     */
    protected function resolveBaseFilters(
        Request $request,
        array $sortColumnMap,
        string $defaultSortBy = 'updatedAt',
        string $defaultSortDir = 'desc',
        array $perPageOptions = [10, 25, 50, 100],
    ): array {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', $defaultSortBy));
        $sortByKey = is_string($requestedSortBy) && array_key_exists($requestedSortBy, $sortColumnMap)
            ? $requestedSortBy
            : $defaultSortBy;

        $requestedSortDir = strtolower((string) $request->query('sortDir', $request->query('sort_dir', $defaultSortDir)));
        $sortDir = in_array($requestedSortDir, ['asc', 'desc'], true) ? $requestedSortDir : $defaultSortDir;

        $requestedPerPage = (int) $request->query('perPage', $request->query('per_page', $perPageOptions[0]));
        $perPage = in_array($requestedPerPage, $perPageOptions, true) ? $requestedPerPage : $perPageOptions[0];

        return [
            'search' => $trimmedSearch !== '' ? $trimmedSearch : null,
            'sortBy' => $sortByKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $sortColumnMap[$sortByKey],
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => max(1, (int) $request->query('page', 1)),
        ];
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<int, string>  $columns
     */
    protected function applyLikeSearch(Builder $query, ?string $search, array $columns): void
    {
        if ($search === null || $columns === []) {
            return;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
        $likePattern = '%'.mb_strtolower($escaped).'%';

        $query->where(static function (Builder $subQuery) use ($columns, $likePattern): void {
            foreach ($columns as $idx => $column) {
                $sql = "LOWER(COALESCE(CAST({$column} AS TEXT), '')) like ?";
                if ($idx === 0) {
                    $subQuery->whereRaw($sql, [$likePattern]);
                } else {
                    $subQuery->orWhereRaw($sql, [$likePattern]);
                }
            }
        });
    }

    protected function redirectShowWithFlash(string $routeName, int|string $id, string $type, string $message): RedirectResponse
    {
        return redirect()
            ->route($routeName, ['id' => $id])
            ->with([
                'type' => $type,
                'message' => $message,
            ]);
    }

    protected function redirectIndexWithFlash(string $routeName, string $type, string $message): RedirectResponse
    {
        return redirect()
            ->route($routeName)
            ->with([
                'type' => $type,
                'message' => $message,
            ]);
    }

    protected function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }
}
