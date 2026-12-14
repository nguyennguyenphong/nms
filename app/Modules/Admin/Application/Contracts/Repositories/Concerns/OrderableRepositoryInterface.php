<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories\Concerns;

/**
 * Contract for repositories supporting display ordering.
 */
interface OrderableRepositoryInterface
{
    /**
     * Retrieve the highest display order value.
     */
    public function getMaxDisplayOrder(): int;
}
