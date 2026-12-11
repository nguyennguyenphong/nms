<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Models\CharityActivity as CharityActivityModel;
use App\Models\ContentSetting;
use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use Illuminate\Support\Str;

class CharityActivityContentSettingHelper
{
    public function sync(
        CharityActivityDTO $dto,
        int $contentId,
        string $slug,
        bool $isCreate
    ): void {
        $settingData = $dto->content_setting ?? [];
        $resolvedSlug = ! empty($settingData['meta_slug'])
            ? Str::slug((string) $settingData['meta_slug'])
            : $slug;
        $canonicalUrl = ! empty($settingData['canonical_url'])
            ? trim((string) $settingData['canonical_url'])
            : null;

        $payload = [
            'status' => $this->resolveContentSettingStatus($dto->status),
            'sort_order' => $settingData['sort_order'] ?? 1,
            'is_public' => $settingData['is_public'] ?? ($isCreate ? 0 : 1),
            'is_featured' => $settingData['is_featured'] ?? 0,
            'is_breaking' => $settingData['is_breaking'] ?? 0,
            'is_repeated' => $settingData['is_repeated'] ?? 0,
            'allow_comment' => $settingData['allow_comment'] ?? 1,
            'allow_share' => $settingData['allow_share'] ?? 1,
            'allow_download' => $settingData['allow_download'] ?? 0,
            'allow_print' => $settingData['allow_print'] ?? 0,
            'notification_method' => $settingData['notification_method'] ?? 'none',
            'slug' => $resolvedSlug,
            'meta_title' => $settingData['meta_title'] ?? null,
            'meta_description' => $settingData['meta_description'] ?? null,
            'meta_keywords' => $settingData['meta_keywords'] ?? null,
            'canonical_url' => $canonicalUrl,
            'updated_by' => $dto->updated_by,
        ];

        if ($isCreate) {
            $payload['created_by'] = $dto->created_by;
        }

        ContentSetting::updateOrCreate(
            [
                'content_type' => CharityActivityModel::class,
                'content_id' => $contentId,
            ],
            $payload
        );
    }

    public function deleteForActivity(int $activityId): void
    {
        ContentSetting::where('content_type', CharityActivityModel::class)
            ->where('content_id', $activityId)
            ->delete();
    }

    public function hasChanged(CharityActivityEntity $entity, CharityActivityDTO $dto): bool
    {
        if (! is_array($dto->content_setting)) {
            return false;
        }

        $esc = $entity->getContentSetting() ?? [];
        $dsc = $dto->content_setting;

        return (int) ($esc['sort_order'] ?? 1) !== (int) ($dsc['sort_order'] ?? 1)
            || trim((string) ($esc['notification_method'] ?? 'none')) !== trim((string) ($dsc['notification_method'] ?? 'none'))
            || (bool) ($esc['is_public'] ?? true) !== (bool) ($dsc['is_public'] ?? true)
            || (bool) ($esc['is_featured'] ?? false) !== (bool) ($dsc['is_featured'] ?? false)
            || (bool) ($esc['is_breaking'] ?? false) !== (bool) ($dsc['is_breaking'] ?? false)
            || (bool) ($esc['is_repeated'] ?? false) !== (bool) ($dsc['is_repeated'] ?? false)
            || (bool) ($esc['allow_comment'] ?? true) !== (bool) ($dsc['allow_comment'] ?? true)
            || (bool) ($esc['allow_share'] ?? true) !== (bool) ($dsc['allow_share'] ?? true)
            || (bool) ($esc['allow_download'] ?? false) !== (bool) ($dsc['allow_download'] ?? false)
            || (bool) ($esc['allow_print'] ?? false) !== (bool) ($dsc['allow_print'] ?? false)
            || trim((string) ($esc['meta_title'] ?? '')) !== trim((string) ($dsc['meta_title'] ?? ''))
            || trim((string) ($esc['meta_description'] ?? '')) !== trim((string) ($dsc['meta_description'] ?? ''))
            || trim((string) ($esc['meta_keywords'] ?? '')) !== trim((string) ($dsc['meta_keywords'] ?? ''))
            || trim((string) ($esc['canonical_url'] ?? '')) !== trim((string) ($dsc['canonical_url'] ?? ''));
    }

    private function resolveContentSettingStatus(string $status): string
    {
        return match ($status) {
            'planned' => 'draft',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            default => 'published',
        };
    }
}
