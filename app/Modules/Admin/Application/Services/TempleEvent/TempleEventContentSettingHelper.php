<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\ContentSetting;
use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\DTOs\TempleEvent\TempleEventDTO;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use Illuminate\Support\Str;

class TempleEventContentSettingHelper
{
    public function resolveSortOrderForCreate(TempleEventDTO $dto): int
    {
        if (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0) {
            return (int) $dto->content_setting['sort_order'];
        }

        return (int) ContentSetting::where('content_type', TempleEventModel::class)->max('sort_order') + 1;
    }

    public function resolveSortOrderForUpdate(TempleEventEntity $existing, TempleEventDTO $dto): int
    {
        if (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0) {
            return (int) $dto->content_setting['sort_order'];
        }

        $currentSetting = $existing->getContentSetting();

        return (int) ($currentSetting['sort_order'] ?? 1);
    }

    public function sync(
        TempleEventDTO $dto,
        int $contentId,
        string $slug,
        int $sortOrder,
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
            'status' => $dto->status === 'published' ? 'published' : 'draft',
            'sort_order' => $sortOrder,
            'is_public' => $settingData['is_public'] ?? $isCreate,
            'is_featured' => $settingData['is_featured'] ?? false,
            'is_breaking' => $settingData['is_breaking'] ?? false,
            'is_repeated' => $settingData['is_repeated'] ?? false,
            'allow_comment' => $settingData['allow_comment'] ?? $isCreate,
            'allow_share' => $settingData['allow_share'] ?? $isCreate,
            'allow_download' => $settingData['allow_download'] ?? false,
            'allow_print' => $settingData['allow_print'] ?? false,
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
                'content_type' => TempleEventModel::class,
                'content_id' => $contentId,
            ],
            $payload
        );
    }

    public function deleteForEvent(int $eventId): void
    {
        ContentSetting::where('content_type', TempleEventModel::class)
            ->where('content_id', $eventId)
            ->delete();
    }

    public function hasChanged(TempleEventEntity $entity, TempleEventDTO $dto, int $sortOrder): bool
    {
        $esc = $entity->getContentSetting() ?? [];
        $dsc = $dto->content_setting ?? [];
        $expectedSlug = ! empty($dsc['meta_slug']) ? Str::slug((string) $dsc['meta_slug']) : ($esc['slug'] ?? '');

        return (int) ($esc['sort_order'] ?? 1) !== $sortOrder
            || ($esc['notification_method'] ?? 'none') !== ($dsc['notification_method'] ?? 'none')
            || (bool) ($esc['is_public'] ?? true) !== (bool) ($dsc['is_public'] ?? true)
            || (bool) ($esc['is_featured'] ?? false) !== (bool) ($dsc['is_featured'] ?? false)
            || (bool) ($esc['is_breaking'] ?? false) !== (bool) ($dsc['is_breaking'] ?? false)
            || (bool) ($esc['is_repeated'] ?? false) !== (bool) ($dsc['is_repeated'] ?? false)
            || (bool) ($esc['allow_comment'] ?? true) !== (bool) ($dsc['allow_comment'] ?? true)
            || (bool) ($esc['allow_share'] ?? true) !== (bool) ($dsc['allow_share'] ?? true)
            || (bool) ($esc['allow_download'] ?? false) !== (bool) ($dsc['allow_download'] ?? false)
            || (bool) ($esc['allow_print'] ?? false) !== (bool) ($dsc['allow_print'] ?? false)
            || ($esc['slug'] ?? '') !== $expectedSlug
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '')
            || ($esc['canonical_url'] ?? '') !== ($dsc['canonical_url'] ?? '');
    }
}
