<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Security;

use App\Models\User;

class PermissionChecker
{
    protected User $user;

    public function forUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function allows(string $permission): bool
    {
        if (! $this->user->is_active || $this->user->isLocked()) {
            return false;
        }

        return $this->user->canDo($permission);
    }
}
