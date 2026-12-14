<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Models\ContentSetting;
use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;

class TempleNewsContentSettingHelper
{
    private const BOOLEAN_KEYS = [
        'is_public',
        'is_featured',
        'is_breaking',
        'is_repeated',
        'allow_comment',
        'allow_share',
        'allow_download',
        'allow_print',
    ];

    private const STRING_KEYS = [
        'meta_title',
        'meta_slug',
        'meta_description',
        'meta_keywords',
        'canonical_url',
    ];

    /**
     * @param  array<string, mixed>|null  $contentSetting
     */
    public function resolveSortOrder(?array $contentSetting, ?TempleNewsEntity $existing = null): int
    {
        if (! empty($contentSetting['sort_order']) && (int) $contentSetting['sort_order'] > 0) {
            return (int) $contentSetting['sort_order'];
        }

        if ($existing !== null) {
            $existingSetting = $existing->getContentSetting();
            if ($existingSetting && ! empty($existingSetting['sort_order'])) {
                return (int) $existingSetting['sort_order'];
            }
        }

        return (int) ContentSetting::query()
            ->where('content_type', TempleNewsModel::class)
            ->max('sort_order') + 1;
    }

    public function sync(
        TempleNewsDTO $dto,
        int $contentId,
        string $slug,
        int $sortOrder,
        bool $isCreate
    ): void {
        $settingData = $dto->content_setting ?? [];

        $payload = [
            'status' => $dto->status === 'published' ? 'published' : 'draft',
            'sort_order' => $sortOrder,
            'is_public' => $settingData['is_public'] ?? true,
            'is_featured' => $settingData['is_featured'] ?? false,
            'is_breaking' => $settingData['is_breaking'] ?? false,
            'is_repeated' => $settingData['is_repeated'] ?? false,
            'allow_comment' => $settingData['allow_comment'] ?? true,
            'allow_share' => $settingData['allow_share'] ?? true,
            'allow_download' => $settingData['allow_download'] ?? false,
            'allow_print' => $settingData['allow_print'] ?? false,
            'notification_method' => $settingData['notification_method'] ?? 'none',
            'slug' => $slug,
            'meta_title' => $settingData['meta_title'] ?? null,
            'meta_slug' => $settingData['meta_slug'] ?? null,
            'meta_description' => $settingData['meta_description'] ?? null,
            'meta_keywords' => $settingData['meta_keywords'] ?? null,
            'canonical_url' => $settingData['canonical_url'] ?? null,
            'updated_by' => $dto->updated_by,
        ];

        if ($isCreate) {
            $payload['created_by'] = $dto->created_by;
        }

        ContentSetting::query()->updateOrCreate(
            [
                'content_type' => TempleNewsModel::class,
                'content_id' => $contentId,
            ],
            $payload
        );
    }

    /**
     * @param  array<string, mixed>|null  $existingSetting
     * @param  array<string, mixed>  $newSetting
     */
    public function hasChanged(?array $existingSetting, array $newSetting, int $sortOrder): bool
    {
        if (! $existingSetting) {
            return true;
        }

        $baseChanged = (int) ($existingSetting['sort_order'] ?? 0) !== $sortOrder
            || ($existingSetting['notification_method'] ?? 'none') !== ($newSetting['notification_method'] ?? 'none');

        if ($baseChanged) {
            return true;
        }

        return $this->hasBooleanOrStringChanges($existingSetting, $newSetting);
    }

    /**
     * @param  array<string, mixed>  $existingSetting
     * @param  array<string, mixed>  $newSetting
     */
    private function hasBooleanOrStringChanges(array $existingSetting, array $newSetting): bool
    {
        foreach (self::BOOLEAN_KEYS as $key) {
            if ((bool) ($existingSetting[$key] ?? false) !== (bool) ($newSetting[$key] ?? false)) {
                return true;
            }
        }

        foreach (self::STRING_KEYS as $key) {
            if ((string) ($existingSetting[$key] ?? '') !== (string) ($newSetting[$key] ?? '')) {
                return true;
            }
        }

        return false;
    }

    public function deleteForNews(int $newsId): void
    {
        ContentSetting::query()
            ->where('content_type', TempleNewsModel::class)
            ->where('content_id', $newsId)
            ->delete();
    }
}
