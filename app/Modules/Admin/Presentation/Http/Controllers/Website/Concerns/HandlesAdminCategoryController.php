<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Concerns;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Shared filter resolution, redirect helpers, logging, and user name batching
 * for admin category Inertia controllers.
 */
trait HandlesAdminCategoryController
{
    private const CATEGORY_PER_PAGE_OPTIONS = [10, 25, 50, 100];

    abstract protected function indexRouteName(): string;

    /**
     * @return array<string, string>
     */
    abstract protected function sortColumnMap(): array;

    /**
     * @return array{search: ?string, sortBy: string, sortDir: string, perPage: int, sort_by: string, sort_dir: string, per_page: int, page: int}
     */
    protected function resolveFilters(Request $request): array
    {
        $rawSearch = $request->query('search');
        $trimmedSearch = is_string($rawSearch) ? trim($rawSearch) : '';
        $search = $trimmedSearch !== '' ? $trimmedSearch : null;

        $requestedSortBy = $request->query('sortBy', $request->query('sort_by', 'updatedAt'));
        $requestedSortDirection = $request->query('sortDir', $request->query('sort_dir', 'desc'));
        $requestedPerPage = $request->query('perPage', $request->query('per_page', '10'));
        $requestedPage = $request->query('page', '1');

        $sortMap = $this->sortColumnMap();
        $hasValidSort = is_string($requestedSortBy) && isset($sortMap[$requestedSortBy]);
        $dbSortColumn = $hasValidSort ? $sortMap[$requestedSortBy] : 'updated_at';
        $camelSortKey = $hasValidSort ? $requestedSortBy : 'updatedAt';

        $sortDir = $requestedSortDirection === 'asc' ? 'asc' : 'desc';

        $perPage = is_numeric($requestedPerPage) && in_array((int) $requestedPerPage, self::CATEGORY_PER_PAGE_OPTIONS, true)
            ? (int) $requestedPerPage
            : 10;

        $page = is_numeric($requestedPage) ? max(1, (int) $requestedPage) : 1;

        return [
            'search' => $search,
            'sortBy' => $camelSortKey,
            'sortDir' => $sortDir,
            'perPage' => $perPage,
            'sort_by' => $dbSortColumn,
            'sort_dir' => $sortDir,
            'per_page' => $perPage,
            'page' => $page,
        ];
    }

    protected function redirectBackWithError(string $message): RedirectResponse
    {
        return redirect()
            ->back()
            ->withInput()
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    protected function redirectIndexWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route($this->indexRouteName())
            ->with([
                'type' => 'error',
                'message' => $message,
            ]);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    protected function logError(string $message, \Throwable $exception, array $context = []): void
    {
        Log::error($message, [
            ...$context,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }

    /**
     * @param  iterable<int, mixed>  $entities
     * @return array<int, string>
     */
    protected function resolveUserNames(iterable $entities): array
    {
        $userIds = [];

        foreach ($entities as $entity) {
            if (! is_object($entity) || ! method_exists($entity, 'getAudit')) {
                continue;
            }

            $audit = $entity->getAudit();
            if ($audit->getCreatedBy() !== null) {
                $userIds[] = $audit->getCreatedBy();
            }
            if ($audit->getUpdatedBy() !== null) {
                $userIds[] = $audit->getUpdatedBy();
            }
        }

        $uniqueIds = array_values(array_unique($userIds));

        return $uniqueIds === []
            ? []
            : User::query()
                ->whereIn('id', $uniqueIds)
                ->pluck('username', 'id')
                ->all();
    }
}
