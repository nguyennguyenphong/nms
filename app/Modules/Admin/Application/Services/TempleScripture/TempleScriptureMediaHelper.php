<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScripture;

use App\Modules\Admin\Presentation\Http\Requests\TempleScripture\TempleScriptureRequest;
use App\Modules\Common\Infrastructure\Support\MediaStorage;
use Illuminate\Support\Facades\Storage;

/**
 * Handles media preparation, URL sanitization, and temporary file cleanup for Temple Scriptures.
 */
class TempleScriptureMediaHelper
{
    private const TEMP_IMAGE_DIR = 'temple-scripture/images/temp';

    private const TEMP_DOCUMENT_DIR = 'temple-scripture/documents/temp';

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function prepareStoreData(TempleScriptureRequest $request, array $data): array
    {
        if ($request->hasFile('pdf_url')) {
            $pdfFile = $request->file('pdf_url');
            $data['pdf_file_size'] = $pdfFile->getSize();
            $data['pdf_url'] = MediaStorage::store($pdfFile, self::TEMP_DOCUMENT_DIR);
        } else {
            $data['pdf_url'] = $this->sanitizeExternalUrl($data['pdf_url'] ?? null);
        }

        if ($request->hasFile('epub_url')) {
            $data['epub_url'] = MediaStorage::store($request->file('epub_url'), self::TEMP_DOCUMENT_DIR);
        } else {
            $data['epub_url'] = $this->sanitizeExternalUrl($data['epub_url'] ?? null);
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = MediaStorage::store($request->file('cover_image'), self::TEMP_IMAGE_DIR);
        } else {
            $data['cover_image'] = $this->sanitizeExternalUrl($data['cover_image'] ?? null);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function prepareUpdateData(TempleScriptureRequest $request, array $data): array
    {
        if ($request->hasFile('pdf_url')) {
            $pdfFile = $request->file('pdf_url');
            $data['pdf_file_size'] = $pdfFile->getSize();
            $data['pdf_url'] = MediaStorage::store($pdfFile, self::TEMP_DOCUMENT_DIR);
        } elseif ($request->boolean('remove_pdf_url')) {
            $data['pdf_url'] = '';
        } else {
            unset($data['pdf_url']);
        }

        if ($request->hasFile('epub_url')) {
            $data['epub_url'] = MediaStorage::store($request->file('epub_url'), self::TEMP_DOCUMENT_DIR);
        } elseif ($request->boolean('remove_epub_url')) {
            $data['epub_url'] = '';
        } else {
            unset($data['epub_url']);
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = MediaStorage::store($request->file('cover_image'), self::TEMP_IMAGE_DIR);
        } elseif ($request->boolean('remove_cover_image')) {
            $data['cover_image'] = '';
        } else {
            unset($data['cover_image']);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function cleanupTempFiles(array $data): void
    {
        foreach (['cover_image', 'pdf_url', 'epub_url'] as $field) {
            $path = $data[$field] ?? null;
            if (! is_string($path) || ! str_contains($path, 'temp')) {
                continue;
            }

            $relative = ltrim(str_replace('storage/', '', $path), '/');
            if ($relative !== '' && Storage::disk('public')->exists($relative)) {
                Storage::disk('public')->delete($relative);
            }
        }
    }

    private function sanitizeExternalUrl(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $scheme = parse_url($trimmed, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
    }
}
