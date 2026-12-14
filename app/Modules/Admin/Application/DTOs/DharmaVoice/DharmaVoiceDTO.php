<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\DharmaVoice;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for DharmaVoice operations.
 */
class DharmaVoiceDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $categoryId,
        public readonly ?int $monasticId,
        public readonly ?string $monasticName,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?string $content,
        public readonly string $type,
        public readonly ?string $mediaUrl,
        public readonly ?int $duration,
        public readonly bool $isFeatured,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $version = null,
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return self::fromArray($data, $userId, id: null, createdBy: $userId, version: 1);
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return self::fromArray(
            $data,
            $userId,
            id: $id,
            createdBy: null,
            version: self::parseNullableInt($data['version'] ?? null),
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function fromArray(
        array $data,
        ?int $userId,
        ?int $id,
        ?int $createdBy,
        ?int $version,
    ): self {
        $hasAccount = array_key_exists('has_account', $data)
            ? self::parseBool($data['has_account'])
            : ! empty($data['monastic_id']);

        $monasticId = $hasAccount ? self::parsePositiveInt($data['monastic_id'] ?? null) : null;
        $monasticName = ! $hasAccount ? self::normalizeNullableString($data['monastic_name'] ?? null) : null;
        $thumbnail = isset($data['thumbnail']) && is_string($data['thumbnail'])
            ? self::normalizeNullableString($data['thumbnail'])
            : null;

        return new self(
            id: $id,
            categoryId: (int) ($data['category_id'] ?? 0),
            monasticId: $monasticId,
            monasticName: $monasticName,
            title: trim((string) ($data['title'] ?? '')),
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::normalizeNullableString($data['description'] ?? null),
            content: isset($data['content']) ? (string) $data['content'] : null,
            type: (string) ($data['type'] ?? 'video'),
            mediaUrl: self::normalizeNullableString($data['media_url'] ?? null),
            duration: self::parseNullableInt($data['duration'] ?? null),
            isFeatured: self::parseBool($data['is_featured'] ?? null),
            status: (string) ($data['status'] ?? 'published'),
            thumbnail: $thumbnail,
            updatedBy: $userId,
            createdBy: $createdBy,
            version: $version,
        );
    }
}
