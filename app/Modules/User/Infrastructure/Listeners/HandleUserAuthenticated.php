<?php

namespace App\Modules\User\Infrastructure\Listeners;

use App\Modules\User\Infrastructure\Events\UserAuthenticated;
use App\Modules\User\Infrastructure\Mail\LoginSuccess;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

// use App\Models\UserLogin;

/**
 * Class HandleUserAuthenticated
 *
 * Handles system reactions after a user authenticates successfully.
 * Implements ShouldQueue to delegate heavy I/O operations to background workers.
 */
class HandleUserAuthenticated implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        // Inject services if needed (e.g., UserRepository)
    }

    /**
     * Handle the event.
     */
    public function handle(UserAuthenticated $event): void
    {
        $user = $event->user;
        $metaData = $event->metaData;

        // 1. If you want to log login history safely within Queue:
        // UserLogin::create([
        //     'user_id'      => $user->id,
        //     'ip_address'   => $metaData['ip'] ?? 'Unknown',
        //     'user_agent'   => $metaData['device'] ?? 'Unknown',
        //     'device'       => str($metaData['device'] ?? 'Unknown')->limit(255),
        //     'logged_in_at' => $metaData['login_at'] ?? now(),
        // ]);

        // 2. Dispatch email to queue safely with context data
        Mail::to($user->email)->send(
            new LoginSuccess($user, $metaData)
        );
    }
}
