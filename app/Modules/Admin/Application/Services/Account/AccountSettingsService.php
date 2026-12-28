<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Account;

use App\Helpers\DateTimeHelper;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class AccountSettingsService
{
    public function __construct(
        private readonly AccountMediaHelper $mediaHelper,
    ) {}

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
                $newStoredAvatarPath = $this->mediaHelper->uploadAvatar($avatarFile);
                $nextAvatar = $newStoredAvatarPath;
            } elseif ($hasAvatarRemoval) {
                $nextAvatar = null;
            }

            DB::transaction(function () use ($user, $nextUsername, $nextEmail, $nextPhone, $nextAvatar): void {
                $user->forceFill([
                    'username' => $nextUsername,
                    'email' => $nextEmail,
                    'phone' => $nextPhone,
                    'user_avatar' => $nextAvatar,
                    'updated_by' => $user->id,
                ])->save();

                $this->mediaHelper->syncUserAvatarMedia($user, $nextAvatar);
            });

            if (is_string($previousAvatar) && $previousAvatar !== $nextAvatar) {
                $this->mediaHelper->deletePublicStorageFile($previousAvatar);
            }

            return true;
        } catch (Throwable $e) {
            if (is_string($newStoredAvatarPath)) {
                $this->mediaHelper->deletePublicStorageFile($newStoredAvatarPath);
            }

            throw $e;
        }
    }
}
