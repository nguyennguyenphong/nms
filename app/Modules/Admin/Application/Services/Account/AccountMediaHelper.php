<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Account;

use App\Models\User;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\RichEditor\RichEditorUploadService;
use App\Modules\Common\Infrastructure\Support\Media\ImageUploadProcessor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AccountMediaHelper
{
    private const STORAGE_PREFIX = 'storage/';

    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'anh-dai-dien-quan-tri',
        'name' => 'Ảnh đại diện quản trị',
        'path' => 'user-avatars',
        'description' => 'Thư mục chứa ảnh đại diện tài khoản quản trị viên',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
        private readonly RichEditorUploadService $uploadService,
    ) {}

    public function uploadAvatar(UploadedFile $file): string
    {
        $stored = $this->uploadService->store($file, 'image', 'user-avatars', ImageUploadProcessor::PRESET_AVATAR);

        return self::STORAGE_PREFIX.$stored['path'];
    }

    public function syncUserAvatarMedia(User $user, ?string $avatarPath): void
    {
        $this->mediaSyncService->dispatchSync(
            modelType: User::class,
            modelId: (int) $user->id,
            collections: [
                'user_avatar' => $avatarPath ? [$avatarPath] : [],
            ],
            folderConfig: self::MEDIA_FOLDER_CONFIG,
            actorId: (int) $user->id,
            labelPrefix: $user->username,
        );
    }

    public function deletePublicStorageFile(?string $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        $relative = str_starts_with($path, self::STORAGE_PREFIX)
            ? substr($path, strlen(self::STORAGE_PREFIX))
            : ltrim($path, '/');

        if ($relative === '' || str_starts_with($relative, 'http://') || str_starts_with($relative, 'https://')) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($relative)) {
            $disk->delete($relative);
        }
    }
}
