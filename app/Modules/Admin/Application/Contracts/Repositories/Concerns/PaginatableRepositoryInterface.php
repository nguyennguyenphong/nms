<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories\Concerns;

use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Contract for repositories supporting paginated filter queries.
 */
interface PaginatableRepositoryInterface
{
    /**
     * Retrieve a paginated list of records matching the given filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;
}
