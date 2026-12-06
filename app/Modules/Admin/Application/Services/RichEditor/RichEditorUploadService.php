<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\RichEditor;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class RichEditorUploadService
{
    private const DEFAULT_CONTEXT = 'general';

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
    public function store(UploadedFile $file, string $kind = 'image', ?string $context = null): array
    {
        $dateSegment = now()->format('Y/m/d');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $originalBaseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugBaseName = Str::slug($originalBaseName) ?: 'media';
        $filename = $slugBaseName.'-'.Str::random(40).'.'.$extension;
        $directory = $dateSegment;

        $storedPath = Storage::disk('public')->putFileAs($directory, $file, $filename);

        if (! is_string($storedPath) || $storedPath === '') {
            throw new RuntimeException('Không thể lưu tệp tải lên vào hệ thống lưu trữ.');
        }

        return [
            'url' => Storage::disk('public')->url($storedPath),
            'path' => $storedPath,
            'name' => $file->getClientOriginalName(),
            'size' => (int) ($file->getSize() ?: 0),
            'mime_type' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'kind' => $kind,
        ];
    }

    private function sanitizeContext(?string $context): string
    {
        if (! is_string($context) || trim($context) === '') {
            return self::DEFAULT_CONTEXT;
        }

        $sanitized = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($context));

        return is_string($sanitized) && $sanitized !== ''
            ? strtolower($sanitized)
            : self::DEFAULT_CONTEXT;
    }
}
