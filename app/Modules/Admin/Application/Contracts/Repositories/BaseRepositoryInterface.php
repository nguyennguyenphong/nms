<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

/**
 * Base contract for integer-keyed domain repositories.
 *
 * @template TEntity of object
 */
interface BaseRepositoryInterface
{
    /**
     * Retrieve all domain entities.
     *
     * @return array<int, TEntity>
     */
    public function getAll(): array;

    /**
     * Delete a record by its primary identifier.
     */
    public function delete(int $id): bool;
}
