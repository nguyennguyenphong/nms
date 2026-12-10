<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\DharmaVoice;

/**
 * Data transfer object for DharmaVoice operations.
 */
class DharmaVoiceDTO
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
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        $hasAccount = array_key_exists('has_account', $data)
            ? (bool) $data['has_account']
            : ! empty($data['monastic_id']);

        $monasticId = $hasAccount && ! empty($data['monastic_id']) ? (int) $data['monastic_id'] : null;
        $monasticName = ! $hasAccount && ! empty($data['monastic_name']) ? trim((string) $data['monastic_name']) : null;

        return new self(
            id: null,
            categoryId: (int) ($data['category_id'] ?? 0),
            monasticId: $monasticId,
            monasticName: $monasticName,
            title: trim((string) ($data['title'] ?? '')),
            slug: ! empty($data['slug']) ? trim((string) $data['slug']) : null,
            description: isset($data['description']) && trim((string) $data['description']) !== '' ? trim((string) $data['description']) : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            type: (string) ($data['type'] ?? 'video'),
            mediaUrl: isset($data['media_url']) && trim((string) $data['media_url']) !== '' ? trim((string) $data['media_url']) : null,
            duration: isset($data['duration']) && $data['duration'] !== '' && $data['duration'] !== null ? (int) $data['duration'] : null,
            isFeatured: (bool) ($data['is_featured'] ?? false),
            status: (string) ($data['status'] ?? 'published'),
            thumbnail: isset($data['thumbnail']) && is_string($data['thumbnail']) && trim($data['thumbnail']) !== '' ? trim($data['thumbnail']) : null,
            updatedBy: $userId,
            createdBy: $userId,
            version: 1,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        $hasAccount = array_key_exists('has_account', $data)
            ? (bool) $data['has_account']
            : ! empty($data['monastic_id']);

        $monasticId = $hasAccount && ! empty($data['monastic_id']) ? (int) $data['monastic_id'] : null;
        $monasticName = ! $hasAccount && ! empty($data['monastic_name']) ? trim((string) $data['monastic_name']) : null;

        return new self(
            id: $id,
            categoryId: (int) ($data['category_id'] ?? 0),
            monasticId: $monasticId,
            monasticName: $monasticName,
            title: trim((string) ($data['title'] ?? '')),
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? trim((string) $data['slug']) : null,
            description: array_key_exists('description', $data) && $data['description'] !== null && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
            content: array_key_exists('content', $data) ? ($data['content'] !== null ? (string) $data['content'] : null) : null,
            type: (string) ($data['type'] ?? 'video'),
            mediaUrl: array_key_exists('media_url', $data) && $data['media_url'] !== null && trim((string) $data['media_url']) !== ''
                ? trim((string) $data['media_url'])
                : null,
            duration: isset($data['duration']) && $data['duration'] !== '' && $data['duration'] !== null ? (int) $data['duration'] : null,
            isFeatured: (bool) ($data['is_featured'] ?? false),
            status: (string) ($data['status'] ?? 'published'),
            thumbnail: array_key_exists('thumbnail', $data) && is_string($data['thumbnail']) && trim($data['thumbnail']) !== ''
                ? trim($data['thumbnail'])
                : null,
            updatedBy: $userId,
            version: isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : null,
        );
    }
}
