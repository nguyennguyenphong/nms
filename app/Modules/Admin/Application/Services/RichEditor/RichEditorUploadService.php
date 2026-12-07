<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RichEditor;

use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Domain\Exceptions\MediaStorageException;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RichEditorUploadService
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const RICH_EDITOR_FOLDER = [
        'slug' => 'rich-editor-media',
        'name' => 'Rich Editor Media',
        'path' => 'rich-editor',
        'description' => 'Media tải lên từ trình soạn thảo nội dung',
    ];

    public function __construct(
        private readonly ModelMediaSyncService $mediaSyncService,
    ) {}

    /**
     * Store an uploaded rich-editor file securely on the public disk.
     *
     * @return array{
     *     url: string,
     *     path: string,
     *     name: string,
     *     size: int,
     *     mime_type: string,
     *     kind: string
     * }
     */
    /**
     * @return array<string, mixed>
     */
    public function store(UploadedFile $file, string $kind = 'image', ?string $context = null): array
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        $dateSegment = now()->format('Y/m/d');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $originalBaseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugBaseName = Str::slug($originalBaseName) ?: 'media';
        $filename = $slugBaseName.'-'.Str::random(40).'.'.$extension;
        $directory = $dateSegment;

        $storedPath = $disk->putFileAs($directory, $file, $filename);

        if (! is_string($storedPath) || $storedPath === '') {
            throw MediaStorageException::failedToStore($directory.'/'.$filename);
        }

        $actorId = Auth::id();

        $this->mediaSyncService->registerUploadedMedia(
            relativePath: $storedPath,
            folderConfig: $this->resolveFolderConfig($context),
            actorId: $actorId !== null ? (int) $actorId : null,
            originalName: $file->getClientOriginalName(),
        );

        return [
            'url' => $disk->url($storedPath),
            'path' => $storedPath,
            'name' => $file->getClientOriginalName(),
            'size' => (int) ($file->getSize() ?: 0),
            'mime_type' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'kind' => $kind,
        ];
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    private function resolveFolderConfig(?string $context): array
    {
        if (! is_string($context) || trim($context) === '') {
            return self::RICH_EDITOR_FOLDER;
        }

        $slug = Str::slug($context);
        if ($slug === '') {
            return self::RICH_EDITOR_FOLDER;
        }

        return [
            'slug' => 'rich-editor-'.$slug,
            'name' => 'Rich Editor ('.$slug.')',
            'path' => 'rich-editor/'.$slug,
            'description' => 'Media tải lên từ trình soạn thảo ('.$slug.')',
        ];
    }
}
