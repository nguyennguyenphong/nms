<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Account;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class AccountSettingsController extends Controller
{
    public function index(): Response
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        return Inertia::render('admin/account/settings', [
            'account' => [
                'username' => $user->username,
                'email' => $user->email,
                'phone' => $user->phone,
                'user_avatar' => $user->user_avatar,
                'last_login_at' => DateTimeHelper::formatNullableDateTime($user->last_login_at),
                'last_login_ip' => $user->last_login_ip,
            ],
            'urls' => [
                'dashboard' => route('admin.dashboard.index'),
                'security' => route('admin.account.security'),
                'update' => route('admin.account.settings.update'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('admin')->user();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'user_avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $previousAvatar = $user->user_avatar;
        $newStoredAvatarPath = null;

        try {
            $nextAvatar = $previousAvatar;

            if ($request->hasFile('user_avatar')) {
                /** @var UploadedFile $avatarFile */
                $avatarFile = $request->file('user_avatar');
                $newStoredAvatarPath = $this->storeAvatar($avatarFile);
                $nextAvatar = 'storage/'.$newStoredAvatarPath;
            } elseif ($request->boolean('remove_avatar')) {
                $nextAvatar = null;
            }

            DB::transaction(static function () use ($user, $validated, $nextAvatar): void {
                $phone = isset($validated['phone']) ? trim((string) $validated['phone']) : '';

                $user->forceFill([
                    'username' => trim((string) $validated['username']),
                    'email' => strtolower(trim((string) $validated['email'])),
                    'phone' => $phone !== '' ? $phone : null,
                    'user_avatar' => $nextAvatar,
                    'updated_by' => $user->id,
                ])->save();
            });

            if (
                is_string($previousAvatar)
                && $previousAvatar !== $nextAvatar
                && str_starts_with($previousAvatar, 'storage/avatars/')
            ) {
                $this->deleteStoredAvatar(Str::after($previousAvatar, 'storage/'));
            }
        } catch (Throwable $e) {
            if (is_string($newStoredAvatarPath)) {
                $this->deleteStoredAvatar($newStoredAvatarPath);
            }

            Log::error('Failed to update admin account settings', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'username' => trans('admin.accountSettings.updateFailed'),
            ]);
        }

        return back()->with('success', trans('admin.accountSettings.updatedSuccess'));
    }

    private function storeAvatar(UploadedFile $file): string
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'png');
        $filename = 'avatar-'.Str::random(32).'.'.$extension;
        $storedPath = $disk->putFileAs('avatars', $file, $filename);

        if (! is_string($storedPath) || $storedPath === '') {
            throw new \RuntimeException('Failed to store admin avatar file.');
        }

        return $storedPath;
    }

    private function deleteStoredAvatar(string $relativePath): void
    {
        if ($relativePath === '' || ! str_starts_with($relativePath, 'avatars/')) {
            return;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            $disk->delete($relativePath);
        }
    }
}
