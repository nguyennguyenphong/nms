<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities\Concerns;

use InvalidArgumentException;

/**
 * Provides optimistic locking version tracking for domain entities.
 */
trait HasVersion
{
    protected int $version = 1;

    public function getVersion(): int
    {
        return $this->version;
    }

    protected function applyVersion(?int $version): void
    {
        if ($version !== null) {
            $this->version = $version;
        }
    }

    protected function validateVersion(): void
    {
        if ($this->version < 1) {
            throw new InvalidArgumentException('Version must be greater than or equal to 1.');
        }
    }
}
