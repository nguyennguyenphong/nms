<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCampaign;

use Illuminate\Contracts\Validation\ValidationRule;

class CampaignDescriptionRule implements ValidationRule
{
    private const MAX_IMAGES = 3;

    /**
     * Validate meaningful editor content and its image count.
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
            $fail('Vui lòng nhập nội dung mô tả chiến dịch.');

            return;
        }

        if ($imageCount > self::MAX_IMAGES) {
            $fail('Nội dung mô tả chiến dịch chỉ được chứa tối đa 3 ảnh.');
        }
    }
}
