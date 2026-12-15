<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleInfo;

use App\Models\TempleInfo;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class TempleInfoHistoryRule implements ValidationRule
{
    private const MAX_IMAGES = 2;

    private const MAX_IMAGE_SIZE_KILOBYTES = 10240;

    public function __construct(private readonly ?string $recordCode = null) {}

    /**
     * Validate editor content and ensure embedded images came from approved uploads.
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\s\x{00A0}]+/u', '', $text) ?? '';
        $imageCount = preg_match_all('/<img\b/i', $value);
        $imageCount = $imageCount === false ? 0 : $imageCount;

        if ($text === '' && $imageCount === 0) {
            $fail(trans('admin.validation.historyRequired'));

            return;
        }

        if ($imageCount > self::MAX_IMAGES) {
            $fail(trans('admin.validation.historyMaxImages', ['max' => self::MAX_IMAGES]));

            return;
        }

        if ($imageCount === 0) {
            return;
        }

        preg_match_all('/<img\b[^>]*\bsrc=(["\'])(.*?)\1/i', $value, $matches);
        $imageUrls = array_values(array_unique(array_map('html_entity_decode', $matches[2] ?? [])));
        if (count($imageUrls) === 0) {
            $fail(trans('admin.validation.historyApprovedImagesOnly'));

            return;
        }

        $existingUrls = [];
        if ($this->recordCode !== null) {
            $existingHistory = TempleInfo::query()->where('id', $this->recordCode)->value('history');
            preg_match_all('/<img\b[^>]*\bsrc=(["\'])(.*?)\1/i', $existingHistory ?? '', $existingMatches);
            $existingUrls = array_map('html_entity_decode', $existingMatches[2] ?? []);
        }

        $newImageUrls = array_diff($imageUrls, $existingUrls);
        if ($newImageUrls === []) {
            return;
        }

        $validImages = DB::table('temple_media')
            ->whereIn('url', $newImageUrls)
            ->where('path', 'like', 'temple_info/%')
            ->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->whereIn('extension', ['jpg', 'jpeg', 'png', 'gif', 'webp'])
            ->where('size', '<=', self::MAX_IMAGE_SIZE_KILOBYTES * 1024)
            ->distinct()
            ->count('url');

        if ($validImages !== count($newImageUrls)) {
            $fail(trans('admin.validation.historyInvalidImages'));
        }
    }
}
