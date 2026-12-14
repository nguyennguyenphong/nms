<?php

namespace App\Modules\Admin\Infrastructure\Jobs\Auth;

use App\Models\User;
use App\Modules\Admin\Infrastructure\Mail\AdminResetPasswordMail;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAdminOtpEmailJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public string $otp,
        public array $metaData = []
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        Mail::to($this->user->email)->send(new AdminResetPasswordMail(
            $this->user,
            $this->otp,
            $this->metaData
        ));
    }
}
