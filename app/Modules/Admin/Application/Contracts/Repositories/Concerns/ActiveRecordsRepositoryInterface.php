<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories\Concerns;

/**
 * Contract for repositories supporting active record retrieval.
 *
 * @template TEntity of object
 */
interface ActiveRecordsRepositoryInterface
{
    /**
     * Retrieve all active domain entities.
     *
     * @return array<int, TEntity>
     */
    public function getActive(): array;
}
