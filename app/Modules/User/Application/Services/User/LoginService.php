<?php

namespace App\Modules\User\Application\Services\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginService
{
    /**
     * Summary of execute
     */
    public function execute(
        string $email,
        string $password,
        bool $remember = false
    ): string {
        if (! Auth::attempt(
            ['email' => $email, 'password' => $password, 'status' => 'active'],
            $remember
        )) {
            throw ValidationException::withMessages([
                'email' => 'Email hoặc mật khẩu không đúng',
            ]);
        }

        request()->session()->regenerate();

        $user = Auth::user();

        $this->updateLoginMeta($user);

        return $this->redirectByRole($user);
    }

    /**
     * Summary of redirectByRole
     *
     * @param  mixed  $user
     */
    protected function redirectByRole($user): string
    {
        // if ($user->hasAnyRole(config('roles.dashboard_access'))) {
        //     return route('dashboard.index');
        // }

        return route('home.index');
    }

    /**
     * Summary of updateLoginMeta
     *
     * @param  mixed  $user
     */
    protected function updateLoginMeta($user): void
    {
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
            'login_attempts' => 0,
        ]);
    }
}
