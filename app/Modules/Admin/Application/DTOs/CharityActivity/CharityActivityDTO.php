<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\CharityActivity;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for CharityActivity operations.
 */
class CharityActivityDTO extends BaseDTO
{
    /**
     * @param  array<string, mixed>|null  $contentSetting
     * @param  array<int, mixed>|null  $tags
     */
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $slug,
        public readonly ?int $fundId,
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $content,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
        public readonly ?float $targetAmount,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner = null,
        public readonly ?array $contentSetting = null,
        public readonly int $version = 1,
        public readonly ?int $createdBy = null,
        public readonly ?int $updatedBy = null,
        public readonly string $type = 'difficult_circumstances',
        public readonly ?string $address = null,
        public readonly ?array $tags = null,
        public readonly ?bool $removeThumbnail = null,
        public readonly ?bool $removeBanner = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            id: null,
            slug: self::normalizeNullableString($data['slug'] ?? null),
            fundId: self::parsePositiveInt($data['fund_id'] ?? null),
            title: (string) ($data['title'] ?? ''),
            description: self::normalizeNullableString($data['description'] ?? null),
            content: (string) ($data['content'] ?? ''),
            startDate: self::normalizeNullableString($data['start_date'] ?? null),
            endDate: self::normalizeNullableString($data['end_date'] ?? null),
            targetAmount: self::parseNullableFloat($data['target_amount'] ?? null),
            status: (string) ($data['status'] ?? 'planned'),
            thumbnail: ! empty($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: ! empty($data['banner']) ? (string) $data['banner'] : null,
            contentSetting: ! empty($data['content_setting']) && is_array($data['content_setting']) ? $data['content_setting'] : null,
            version: 1,
            createdBy: $userId,
            updatedBy: $userId,
            type: (string) ($data['type'] ?? 'difficult_circumstances'),
            address: self::normalizeNullableString($data['address'] ?? null),
            tags: ! empty($data['tags']) && is_array($data['tags']) ? array_values(array_filter($data['tags'])) : null,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            slug: self::normalizeNullableString($data['slug'] ?? null),
            fundId: self::parsePositiveInt($data['fund_id'] ?? null),
            title: (string) ($data['title'] ?? ''),
            description: self::normalizeNullableString($data['description'] ?? null),
            content: (string) ($data['content'] ?? ''),
            startDate: self::normalizeNullableString($data['start_date'] ?? null),
            endDate: self::normalizeNullableString($data['end_date'] ?? null),
            targetAmount: self::parseNullableFloat($data['target_amount'] ?? null),
            status: (string) ($data['status'] ?? 'planned'),
            thumbnail: array_key_exists('thumbnail', $data) ? $data['thumbnail'] : null,
            banner: array_key_exists('banner', $data) ? $data['banner'] : null,
            contentSetting: ! empty($data['content_setting']) && is_array($data['content_setting']) ? $data['content_setting'] : null,
            version: (int) ($data['version'] ?? 1),
            updatedBy: $userId,
            type: (string) ($data['type'] ?? 'difficult_circumstances'),
            address: self::normalizeNullableString($data['address'] ?? null),
            tags: array_key_exists('tags', $data) && is_array($data['tags']) ? array_values(array_filter($data['tags'])) : null,
            removeThumbnail: self::parseBool($data['remove_thumbnail'] ?? null),
            removeBanner: self::parseBool($data['remove_banner'] ?? null),
            operation: 'update',
        );
    }
}
