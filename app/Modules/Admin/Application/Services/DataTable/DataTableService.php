<?php

namespace App\Modules\Admin\Application\Services\DataTable;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Enterprise Generic DataTable Service.
 *
 * Provides reusable request normalization, dynamic full-text search across
 * direct columns, relationships, localized enums/statuses, numeric fields,
 * multi-format date parsing, sorting, and standardized pagination payload formatting.
 */
class DataTableService
{
    protected ?Builder $query = null;
    protected ?int $totalRecords = null;
    protected array $searchableColumns = [];
    protected array $searchableRelations = [];
    protected array $searchableDates = [];
    protected array $searchableNumbers = [];
    protected array $searchableEnums = [];
    protected array $allowedSorts = ['id'];
    protected string $defaultSortBy = 'id';
    protected string $defaultSortDir = 'desc';
    protected ?Closure $transformer = null;

    /**
     * Set the query builder to filter and paginate.
     */
    public function from(Builder $query, ?int $totalRecords = null): self
    {
        $this->query = $query;
        $this->totalRecords = $totalRecords ?? (clone $query)->count();

        return $this;
    }

    /**
     * Format an existing paginator into the standardized enterprise DataTable payload.
     *
     * @param  LengthAwarePaginator  $paginator
     * @param  int|null  $totalRecords
     * @param  Closure|null  $transformer
     * @return array<string, mixed>
     */
    public function fromPaginator(LengthAwarePaginator $paginator, ?int $totalRecords = null, ?Closure $transformer = null): array
    {
        $items = $paginator->getCollection()->map(function ($item) use ($transformer) {
            if ($transformer) {
                return $transformer($item);
            }
            if (is_array($item)) {
                return $item;
            }
            if (method_exists($item, 'toArray')) {
                return $item->toArray();
            }

            return (array) $item;
        })->values()->all();

        return [
            'success' => true,
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'recordsTotal' => $totalRecords ?? $paginator->total(),
            'recordsFiltered' => $paginator->total(),
        ];
    }

    /**
     * Configure searchable columns directly on the model.
     *
     * @param  array<int, string>  $columns
     */
    public function searchable(array $columns): self
    {
        $this->searchableColumns = $columns;

        return $this;
    }

    /**
     * Configure searchable columns on relationships:
     * Example: ['category' => ['code', 'event_category_name']]
     *
     * @param  array<string, array<int, string>>  $relations
     */
    public function searchableRelations(array $relations): self
    {
        $this->searchableRelations = $relations;

        return $this;
    }

    /**
     * Configure date columns that support flexible date format searching (d-m-Y, d-m-Y, etc.).
     *
     * @param  array<int, string>  $dateColumns
     */
    public function searchableDates(array $dateColumns): self
    {
        $this->searchableDates = $dateColumns;

        return $this;
    }

    /**
     * Configure numeric columns (e.g. view_count, amount, max_participants).
     *
     * @param  array<int, string>  $numberColumns
     */
    public function searchableNumbers(array $numberColumns): self
    {
        $this->searchableNumbers = $numberColumns;

        return $this;
    }

    /**
     * Configure localized enum / status mappings:
     * Example: ['status' => ['published' => ['công khai', 'cong khai', 'published']]]
     *
     * @param  array<string, array<string, array<int, string>|string>>  $enumMappings
     */
    public function searchableEnums(array $enumMappings): self
    {
        $this->searchableEnums = $enumMappings;

        return $this;
    }

    /**
     * Configure allowed sortable column whitelist.
     *
     * @param  array<int, string>  $columns
     * @param  string  $defaultBy
     * @param  string  $defaultDir
     */
    public function allowedSorts(array $columns, string $defaultBy = 'id', string $defaultDir = 'desc'): self
    {
        $this->allowedSorts = $columns;
        $this->defaultSortBy = $defaultBy;
        $this->defaultSortDir = $defaultDir;

        return $this;
    }

    /**
     * Configure item transformer closure: fn ($item) => [...]
     */
    public function transformWith(Closure $transformer): self
    {
        $this->transformer = $transformer;

        return $this;
    }

    /**
     * Normalize request parameters, apply all search, sort, and pagination filters,
     * and return standard DataTable payload.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function handle(Request $request): array
    {
        if ($this->query === null) {
            throw new \RuntimeException('Query builder must be set via from() before calling handle().');
        }

        $rawSearch = trim((string) $request->query('search', ''));
        if ($rawSearch !== '') {
            $this->applySearch($rawSearch);
        }

        $this->applySort($request);

        $perPage = (int) $request->query('per_page', 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        $page = (int) $request->query('page', 1);
        if ($page <= 0) {
            $page = 1;
        }

        $paginator = $this->query->paginate($perPage, ['*'], 'page', $page);

        return $this->fromPaginator(
            $paginator,
            $this->totalRecords,
            $this->transformer
        );
    }

    /**
     * Apply full-text search across all configured facets.
     */
    protected function applySearch(string $rawSearch): void
    {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escaped.'%';
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        $this->query->where(function (Builder $q) use ($search, $rawSearch, $normalized, $ascii) {
            // 1. Direct text columns
            foreach ($this->searchableColumns as $col) {
                $q->orWhere($col, 'like', $search);
            }

            // 2. Numeric columns
            if (is_numeric($rawSearch)) {
                $num = is_float($rawSearch + 0) ? (float) $rawSearch : (int) $rawSearch;
                foreach ($this->searchableNumbers as $numCol) {
                    $q->orWhere($numCol, $num);
                }
            }

            // 3. Relationships
            foreach ($this->searchableRelations as $relation => $columns) {
                $q->orWhereHas($relation, function (Builder $relQuery) use ($columns, $search) {
                    $relQuery->where(function (Builder $subQ) use ($columns, $search) {
                        foreach ($columns as $idx => $col) {
                            if ($idx === 0) {
                                $subQ->where($col, 'like', $search);
                            } else {
                                $subQ->orWhere($col, 'like', $search);
                            }
                        }
                    });
                });
            }

            // 4. Localized Enum Mappings
            foreach ($this->searchableEnums as $field => $mappings) {
                foreach ($mappings as $dbValue => $keywords) {
                    foreach ((array) $keywords as $kw) {
                        $kwNormalized = Str::lower($kw);
                        $kwAscii = Str::ascii($kwNormalized);
                        if (str_contains($normalized, $kwNormalized) || str_contains($ascii, $kwAscii)) {
                            $q->orWhere($field, $dbValue);
                            break;
                        }
                    }
                }
            }

            // 5. Date Parsing & Formats
            if (! empty($this->searchableDates)) {
                $this->applyDateSearch($q, $rawSearch);
            }
        });
    }

    /**
     * Apply date matching across configured date columns.
     */
    protected function applyDateSearch(Builder $q, string $rawSearch): void
    {
        try {
            // d-m-Y or d-m-Y with optional time H:i
            if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $year = $matches[3];
                $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                $formatted = "{$year}-{$month}-{$day}{$time}";

                foreach ($this->searchableDates as $dateCol) {
                    $q->orWhere($dateCol, 'like', '%'.$formatted.'%');
                }
            } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
                $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                $formatted = "-{$month}-{$day}";

                foreach ($this->searchableDates as $dateCol) {
                    $q->orWhere($dateCol, 'like', '%'.$formatted.'%');
                }
            } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
                $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                $year = $matches[2];
                $formatted = "{$year}-{$month}";

                foreach ($this->searchableDates as $dateCol) {
                    $q->orWhere($dateCol, 'like', '%'.$formatted.'%');
                }
            }
        } catch (\Throwable) {
        }
    }

    /**
     * Apply validated sorting to query.
     */
    protected function applySort(Request $request): void
    {
        $sortBy = (string) $request->query('sort_by', $this->defaultSortBy);
        $sortDir = strtolower((string) $request->query('sort_dir', $this->defaultSortDir)) === 'asc' ? 'asc' : 'desc';

        if (in_array($sortBy, $this->allowedSorts, true)) {
            $this->query->orderBy($sortBy, $sortDir);
        } else {
            $this->query->orderBy($this->defaultSortBy, $this->defaultSortDir);
        }
    }
}
