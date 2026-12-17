<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DataTable;

use Illuminate\Http\Request;

/**
 * Shared base class for DataTable query and payload formatting services.
 */
abstract class AbstractDataTableService
{
    protected const DEFAULT_PER_PAGE = 10;

    protected const MAX_PER_PAGE = 200;

    protected function resolvePerPage(
        Request $request,
        int $default = self::DEFAULT_PER_PAGE,
        int $max = self::MAX_PER_PAGE,
    ): int {
        $rawPerPage = $request->query('per_page');

        if (! is_scalar($rawPerPage) || is_bool($rawPerPage)) {
            return $default;
        }

        $perPage = (int) $rawPerPage;

        if ($perPage <= 0 || $perPage > $max) {
            return $default;
        }

        return $perPage;
    }

    /**
     * Extract common search, sorting, and pagination filters from the HTTP request.
     *
     * @return array{search: mixed, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    protected function extractBaseFilters(
        Request $request,
        string $defaultSortBy = 'updated_at',
        string $defaultSortDir = 'desc',
    ): array {
        $rawPage = $request->query('page');
        $page = is_scalar($rawPage) && ! is_bool($rawPage) ? (int) $rawPage : 1;

        return [
            'search' => $request->query('search'),
            'sort_by' => (string) $request->query('sort_by', $defaultSortBy),
            'sort_dir' => (string) $request->query('sort_dir', $defaultSortDir),
            'per_page' => $this->resolvePerPage($request),
            'page' => max(1, $page),
        ];
    }
}
