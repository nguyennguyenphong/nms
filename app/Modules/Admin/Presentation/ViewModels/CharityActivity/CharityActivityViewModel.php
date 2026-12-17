<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\CharityActivity;

use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;
use App\Modules\Admin\Presentation\ViewModels\ContentSetting\ContentSettingViewModel;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;

/**
 * Class CharityActivityViewModel
 *
 * View model representation of a CharityActivity entity for Blade rendering and JSON Datatables.
 */
class CharityActivityViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $fundId,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $content,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
        public readonly ?float $targetAmount,
        public readonly float $raisedAmount,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly int $version,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?string $fundName,
        public readonly ?ContentSettingViewModel $contentSetting = null,
        public readonly string $type = 'difficult_circumstances',
        public readonly ?string $address = null,
        public readonly ?array $tags = null,
        public readonly array $tagIds = [],
    ) {}

    public static function fromEntity(CharityActivityEntity $entity): self
    {
        $contentSettingVM = null;
        if ($entity->getContentSetting()) {
            $cs = $entity->getContentSetting();
            $contentSettingVM = new ContentSettingViewModel(
                id: (int) $cs['id'],
                contentType: (string) $cs['content_type'],
                contentId: (int) $cs['content_id'],
                status: (string) ($cs['status'] ?? 'published'),
                sortOrder: (int) ($cs['sort_order'] ?? 1),
                isPublic: (bool) ($cs['is_public'] ?? false),
                createdAt: (string) $cs['created_at'],
                updatedAt: (string) $cs['updated_at'],
                isFeatured: (bool) ($cs['is_featured'] ?? false),
                isBreaking: (bool) ($cs['is_breaking'] ?? false),
                isRepeated: (bool) ($cs['is_repeated'] ?? false),
                allowComment: (bool) ($cs['allow_comment'] ?? true),
                allowShare: (bool) ($cs['allow_share'] ?? true),
                allowDownload: (bool) ($cs['allow_download'] ?? false),
                allowPrint: (bool) ($cs['allow_print'] ?? false),
                notificationMethod: (string) ($cs['notification_method'] ?? 'none'),
                metaTitle: $cs['meta_title'] ?? null,
                slug: (string) ($cs['slug'] ?? ''),
                metaDescription: $cs['meta_description'] ?? null,
                metaKeywords: $cs['meta_keywords'] ?? null,
                canonicalUrl: $cs['canonical_url'] ?? null,
                deletedAt: null,
                createdBy: null,
                updatedBy: null,
                createdName: null,
                updatedName: null,
            );
        }

        $tagIds = [];
        if (! empty($entity->getTags())) {
            foreach ($entity->getTags() as $tag) {
                $tId = is_array($tag) ? ($tag['id'] ?? null) : ($tag->id ?? null);
                if ($tId !== null) {
                    $tagIds[] = (int) $tId;
                }
            }
        }

        return new self(
            id: $entity->getId(),
            fundId: $entity->getFundId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            startDate: $entity->getStartDate(),
            endDate: $entity->getEndDate(),
            targetAmount: $entity->getTargetAmount(),
            raisedAmount: $entity->getRaisedAmount(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            version: $entity->getVersion(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            fundName: $entity->getFundName(),
            contentSetting: $contentSettingVM,
            type: $entity->getType(),
            address: $entity->getAddress(),
            tags: $entity->getTags(),
            tagIds: $tagIds,
        );
    }

    /**
     * Convert ViewModel to an array suitable for Datatables and API responses.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $contentSetting = $this->contentSetting ? [
            'id' => $this->contentSetting->id,
            'status' => $this->contentSetting->status,
            'sort_order' => $this->contentSetting->sortOrder,
            'is_public' => (bool) $this->contentSetting->isPublic,
            'is_featured' => (bool) $this->contentSetting->isFeatured,
            'is_breaking' => (bool) $this->contentSetting->isBreaking,
            'is_repeated' => (bool) $this->contentSetting->isRepeated,
            'allow_comment' => (bool) $this->contentSetting->allowComment,
            'allow_share' => (bool) $this->contentSetting->allowShare,
            'allow_download' => (bool) $this->contentSetting->allowDownload,
            'allow_print' => (bool) $this->contentSetting->allowPrint,
            'notification_method' => $this->contentSetting->notificationMethod,
            'slug' => $this->contentSetting->slug,
            'meta_title' => $this->contentSetting->metaTitle,
            'meta_description' => $this->contentSetting->metaDescription,
            'meta_keywords' => $this->contentSetting->metaKeywords,
            'canonical_url' => $this->contentSetting->canonicalUrl,
        ] : null;

        $rawKeywords = $contentSetting['meta_keywords'] ?? null;
        $metaKeywords = match (true) {
            is_array($rawKeywords) => array_values(array_filter(array_map('strval', $rawKeywords))),
            is_string($rawKeywords) && trim($rawKeywords) !== '' => array_values(array_filter(array_map('trim', explode(',', $rawKeywords)))),
            default => [],
        };

        $tags = array_map(
            static fn ($tag): array => [
                'id' => (int) (is_array($tag) ? ($tag['id'] ?? 0) : ($tag->id ?? 0)),
                'name' => (string) (is_array($tag) ? ($tag['name'] ?? '') : ($tag->name ?? '')),
                'slug' => (string) (is_array($tag) ? ($tag['slug'] ?? '') : ($tag->slug ?? '')),
            ],
            $this->tags ?? []
        );

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'type' => $this->type,
            'type_label' => CharityActivityType::tryFrom($this->type)?->label() ?? CharityActivityType::OTHER->label(),
            'address' => $this->address,
            'target_amount' => $this->targetAmount,
            'target_amount_formatted' => $this->targetAmount
                ? app(SystemSettingService::class)->formatCurrency($this->targetAmount)
                : 'Không giới hạn',
            'raised_amount' => $this->raisedAmount,
            'raised_amount_formatted' => app(SystemSettingService::class)->formatCurrency($this->raisedAmount),
            'start_date' => $this->startDate,
            'start_date_formatted' => formatDate($this->startDate),
            'end_date' => $this->endDate,
            'end_date_formatted' => formatDate($this->endDate),
            'status' => $this->status,
            'status_label' => CharityActivityStatus::tryFrom($this->status)?->label() ?? CharityActivityStatus::PLANNED->label(),
            'status_badge' => CharityActivityStatus::tryFrom($this->status)?->badge() ?? CharityActivityStatus::PLANNED->badge(),
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'version' => $this->version,
            'content_setting' => $contentSetting,
            'is_public' => (bool) ($contentSetting['is_public'] ?? false),
            'is_featured' => (bool) ($contentSetting['is_featured'] ?? false),
            'is_breaking' => (bool) ($contentSetting['is_breaking'] ?? false),
            'is_repeated' => (bool) ($contentSetting['is_repeated'] ?? false),
            'allow_comment' => (bool) ($contentSetting['allow_comment'] ?? false),
            'allow_share' => (bool) ($contentSetting['allow_share'] ?? false),
            'allow_download' => (bool) ($contentSetting['allow_download'] ?? false),
            'allow_print' => (bool) ($contentSetting['allow_print'] ?? false),
            'meta_title' => $contentSetting['meta_title'] ?? null,
            'meta_slug' => $contentSetting['slug'] ?? null,
            'meta_description' => $contentSetting['meta_description'] ?? null,
            'meta_keywords' => $metaKeywords,
            'canonical_url' => $contentSetting['canonical_url'] ?? null,
            'fund_id' => $this->fundId,
            'fund_name' => $this->fundName,
            'fund_url' => $this->fundId ? route('admin.donation-fund.detail', $this->fundId) : null,
            'tags' => $tags,
            'tag_ids' => $this->tagIds,
            'tag_names' => array_map(static fn (array $tag): string => $tag['name'], $tags),
            'created_name' => $this->createdName ?? '-',
            'updated_name' => $this->updatedName ?? '-',
            'created_at' => $this->createdAt,
            'created_at_formatted' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => $this->updatedAt,
            'updated_at_formatted' => self::formatNullableDatetime($this->updatedAt),
            'detail_url' => $this->id ? route('admin.charity-activity.detail', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.charity-activity.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.charity-activity.delete', $this->id) : null,
            'export_pdf_url' => $this->id ? route('admin.charity-activity.export-pdf', $this->id) : null,
        ];
    }
}
