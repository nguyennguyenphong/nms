<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories\Concerns;

/**
 * Contract for repositories supporting soft-deleted record counting.
 */
interface TrashCountRepositoryInterface
{
    /**
     * Count total soft-deleted records.
     */
    public function getTotalDeletedData(): int;
}
