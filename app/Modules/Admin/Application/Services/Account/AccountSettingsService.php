<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Account;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class AccountSettingsService
{
    /**
     * Build props for the admin account settings page.
     *
     * @return array{
     *     account: array<string, mixed>,
     *     urls: array<string, string>
     * }
     */
    public function getSettingsPayload(User $user): array
    {
        return [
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
        ];
    }

    /**
     * Update the authenticated administrator's profile and avatar.
     *
     * @param  array<string, mixed>  $validated
     *
     * @throws Throwable
     */
    public function updateProfile(
        User $user,
        array $validated,
        ?UploadedFile $avatarFile,
        bool $removeAvatar,
    ): bool {
        $nextUsername = trim((string) $validated['username']);
        $nextEmail = strtolower(trim((string) $validated['email']));
        $phone = isset($validated['phone']) ? trim((string) $validated['phone']) : '';
        $nextPhone = $phone !== '' ? $phone : null;

        $hasAvatarUpload = $avatarFile instanceof UploadedFile;
        $hasAvatarRemoval = $removeAvatar && $user->user_avatar !== null;

        if (
            ! $hasAvatarUpload
            && ! $hasAvatarRemoval
            && $nextUsername === $user->username
            && $nextEmail === $user->email
            && $nextPhone === $user->phone
        ) {
            return false;
        }

        $previousAvatar = $user->user_avatar;
        $newStoredAvatarPath = null;

        try {
            $nextAvatar = $previousAvatar;

            if ($hasAvatarUpload) {
                $newStoredAvatarPath = $this->storeAvatar($avatarFile);
                $nextAvatar = 'storage/'.$newStoredAvatarPath;
            } elseif ($hasAvatarRemoval) {
                $nextAvatar = null;
            }

            DB::transaction(static function () use ($user, $nextUsername, $nextEmail, $nextPhone, $nextAvatar): void {
                $user->forceFill([
                    'username' => $nextUsername,
                    'email' => $nextEmail,
                    'phone' => $nextPhone,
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

            return true;
        } catch (Throwable $e) {
            if (is_string($newStoredAvatarPath)) {
                $this->deleteStoredAvatar($newStoredAvatarPath);
            }

            throw $e;
        }
    }

    private function storeAvatar(UploadedFile $file): string
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'png');
        $filename = 'avatar-'.Str::random(32).'.'.$extension;
        $storedPath = $disk->putFileAs('avatars', $file, $filename);

        if (! is_string($storedPath) || $storedPath === '') {
            throw new RuntimeException('Failed to store admin avatar file.');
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
