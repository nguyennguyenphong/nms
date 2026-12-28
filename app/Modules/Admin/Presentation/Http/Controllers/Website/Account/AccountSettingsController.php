<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Models\User;
use App\Modules\Admin\Application\Services\Account\AccountSettingsService;
use App\Modules\Admin\Presentation\Http\Requests\Account\UpdateAccountSettingsRequest;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class AccountSettingsController extends Controller
{
    public function __construct(
        private readonly AccountSettingsService $accountSettingsService,
    ) {}

    public function index(): Response
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        return Inertia::render(
            'admin/account/settings',
            $this->accountSettingsService->getSettingsPayload($user),
        );
    }

    public function update(UpdateAccountSettingsRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();
        $validated = $request->validated();

        try {
            $updated = $this->accountSettingsService->updateProfile(
                user: $user,
                validated: $validated,
                avatarFile: $request->hasFile('user_avatar') ? $request->file('user_avatar') : null,
                removeAvatar: $request->boolean('remove_avatar'),
            );
        } catch (Throwable $e) {
            Log::error('Failed to update admin account settings', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with([
                'type' => 'error',
                'message' => trans('admin.accountSettings.updateFailed'),
            ]);
        }

        if (! $updated) {
            return back()->with([
                'type' => 'info',
                'message' => trans('admin.messages.noChanges'),
            ]);
        }

        return back()->with([
            'type' => 'success',
            'message' => trans('admin.accountSettings.updatedSuccess'),
        ]);
    }
}
