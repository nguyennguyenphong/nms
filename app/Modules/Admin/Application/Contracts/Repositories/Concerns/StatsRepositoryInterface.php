<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories\Concerns;

/**
 * Contract for repositories providing summary statistics.
 */
interface StatsRepositoryInterface
{
    /**
     * Retrieve aggregate count statistics for the entity.
     *
     * @return array<string, int>
     */
    public function getStats(): array;
}
