<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Models\User;
use App\Modules\Admin\Application\Services\Account\AccountSecurityService;
use App\Modules\Admin\Presentation\Http\Requests\Account\ToggleAccountTwoFactorRequest;
use App\Modules\Admin\Presentation\Http\Requests\Account\UpdateAccountPasswordRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class AccountSecurityController extends Controller
{
    public function __construct(
        private readonly AccountSecurityService $accountSecurityService,
    ) {}

    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        return Inertia::render(
            'admin/account/security',
            $this->accountSecurityService->getSecurityPayload($user, $request->session()->getId()),
        );
    }

    public function updatePassword(UpdateAccountPasswordRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();
        $newPassword = (string) $request->validated('password');

        if ($this->accountSecurityService->isSameAsCurrentPassword($user, $newPassword)) {
            return back()->withErrors([
                'password' => trans('admin.accountSecurity.passwordMustDiffer'),
            ]);
        }

        try {
            $this->accountSecurityService->updatePassword($user, $newPassword);
            $request->session()->regenerate();

            return back()->with([
                'type' => 'success',
                'message' => trans('admin.accountSecurity.passwordUpdated'),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to update admin password', ['user_id' => $user->id, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }

    public function toggleTwoFactor(ToggleAccountTwoFactorRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();
        $enabled = (bool) $request->validated('two_factor_enabled');

        try {
            $updated = $this->accountSecurityService->toggleTwoFactor($user, $enabled);

            if (! $updated) {
                return back()->with([
                    'type' => 'info',
                    'message' => trans('admin.messages.noChanges'),
                ]);
            }

            return back()->with([
                'type' => 'success',
                'message' => $enabled
                    ? trans('admin.accountSecurity.twoFactorEnabledMsg')
                    : trans('admin.accountSecurity.twoFactorDisabledMsg'),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to toggle admin 2FA', ['user_id' => $user->id, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }

    public function revokeSession(Request $request, string $sessionId): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();
        $session = $this->accountSecurityService->findOwnedSession($user, $sessionId);

        if ($session === null) {
            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.notFound'),
            ]);
        }

        if ((string) $session->id === $request->session()->getId()) {
            return back()->with([
                'type' => 'warning',
                'message' => trans('admin.accountSecurity.cannotRevokeCurrentSession'),
            ]);
        }

        try {
            $this->accountSecurityService->revokeSession($session);

            return back()->with([
                'type' => 'success',
                'message' => trans('admin.accountSecurity.sessionRevoked'),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to revoke admin session', ['session_id' => $sessionId, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }

    public function revokeAllSessions(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        try {
            $this->accountSecurityService->revokeAllSessions($user);

            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.auth.login')
                ->with([
                    'type' => 'success',
                    'message' => trans('admin.accountSecurity.allSessionsRevoked'),
                ]);
        } catch (Throwable $e) {
            Log::error('Failed to revoke all admin sessions', ['user_id' => $user->id, 'exception' => $e]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.messages.error'),
            ]);
        }
    }
}
