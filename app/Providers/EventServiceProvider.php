<?php

namespace App\Providers;

use App\Modules\User\Infrastructure\Events\UserAuthenticated;
use App\Modules\User\Infrastructure\Events\UserRegistered;
use App\Modules\User\Infrastructure\Listeners\CreateUserQrCode;
use App\Modules\User\Infrastructure\Listeners\HandleUserAuthenticated;
use App\Modules\User\Infrastructure\Listeners\SendVerificationOtpMail;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    // The event listener mappings for the application.
    protected $listen = [
        UserRegistered::class => [
            SendVerificationOtpMail::class.'@handle',
            CreateUserQrCode::class.'@handle',
        ],
        UserAuthenticated::class => [
            HandleUserAuthenticated::class.'@handle',
        ],
    ];

    /**
     * Summary of shouldDiscoverEvents
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }

    /**
     * Summary of discoverEventsWithin
     */
    protected function discoverEventsWithin(): array
    {
        return [];
    }
}
