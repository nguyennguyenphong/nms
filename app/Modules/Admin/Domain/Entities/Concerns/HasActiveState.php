<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities\Concerns;

/**
 * Provides active/inactive lifecycle state transitions for domain entities.
 */
trait HasActiveState
{
    protected bool $isActive = true;

    public function activate(): void
    {
        $this->isActive = true;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }
}
