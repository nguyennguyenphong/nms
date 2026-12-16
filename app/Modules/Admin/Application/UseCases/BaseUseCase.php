<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases;

use Illuminate\Support\Facades\Auth;

/**
 * Base class for application use cases.
 */
abstract class BaseUseCase
{
    /**
     * Resolve the currently authenticated user ID if present.
     */
    protected function resolveAuthId(): ?int
    {
        $authId = Auth::id() ?? Auth::guard('admin')->id();

        return $authId !== null ? (int) $authId : null;
    }
}
