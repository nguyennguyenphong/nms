<?php

namespace App\Modules\Admin\Application\Security;

use App\Modules\Admin\Domain\Entities\User;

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
        // Super admin shortcut (OPTIONAL)
        if ($this->user->roles()->where('name', 'admin')->exists()) {
            return true;
        }

        // Cache permission
        return cache()->remember(
            $this->cacheKey($permission),
            600,
            fn () => $this->user->permissions()
                ->where('permissions.name', $permission)
                ->exists()
        );
    }

    protected function cacheKey(string $permission): string
    {
        return "perm:user:{$this->user->id}:{$permission}";
    }
}
