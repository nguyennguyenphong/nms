<?php

namespace App\Modules\User\Infrastructure\Listeners;

use App\Modules\User\Infrastructure\Events\UserRegistered;
use App\Modules\User\Infrastructure\Mail\VerificationOtp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendVerificationOtpMail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Summary of afterCommit
     */
    public $afterCommit = true;

    /**
     * Handle the user authenticated event by dispatching the OTP email.
     */
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;
        $otp = $event->otp;

        Log::info('SendVerificationOtpMail fired', [
            'email' => $event->user->email,
            'attempt' => $this->attempts(),
            'job_id' => $this->job?->getJobId(),
        ]);

        if (! empty($otp)) {
            $metaData = [
                'expires_in' => 5,
                'ip' => request()->ip(),
                'device' => request()->userAgent() ?? 'Unknown',
                'time' => now(),
            ];

            Mail::to($user->email)->send(
                new VerificationOtp($user, $otp, $metaData)
            );
        }
    }
}
