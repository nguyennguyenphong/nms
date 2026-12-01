<?php

namespace App\Modules\Admin\Application\DTOs\CharityActivity;

/** Data transfer object for CharityActivity operations. */
class CharityActivityDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly ?string $slug,
        public readonly ?int $fund_id,
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $content,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?float $target_amount,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner = null,
        public readonly ?array $content_setting = null,
        public readonly int $version = 1,
        public readonly ?int $created_by = null,
        public readonly ?int $updated_by = null,
        public readonly string $type = 'difficult_circumstances',
        public readonly ?string $address = null,
        public readonly ?array $tags = null,
        public readonly ?bool $remove_thumbnail = null,
        public readonly ?bool $remove_banner = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            code: ! empty($data['code']) ? trim((string) $data['code']) : null,
            slug: ! empty($data['slug']) ? trim((string) $data['slug']) : null,
            fund_id: ! empty($data['fund_id']) ? (int) $data['fund_id'] : null,
            title: (string) ($data['title'] ?? ''),
            description: isset($data['description']) && trim((string) $data['description']) !== '' ? trim((string) $data['description']) : null,
            content: (string) ($data['content'] ?? ''),
            start_date: ! empty($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: ! empty($data['end_date']) ? (string) $data['end_date'] : null,
            target_amount: isset($data['target_amount']) && $data['target_amount'] !== '' ? (float) $data['target_amount'] : null,
            status: (string) ($data['status'] ?? 'planned'),
            thumbnail: ! empty($data['thumbnail']) ? (string) $data['thumbnail'] : null,
            banner: ! empty($data['banner']) ? (string) $data['banner'] : null,
            content_setting: ! empty($data['content_setting']) && is_array($data['content_setting']) ? $data['content_setting'] : null,
            version: 1,
            created_by: $userId,
            updated_by: $userId,
            type: (string) ($data['type'] ?? 'difficult_circumstances'),
            address: ! empty($data['address']) ? trim((string) $data['address']) : null,
            tags: ! empty($data['tags']) && is_array($data['tags']) ? array_values(array_filter($data['tags'])) : null, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, string $code, ?int $userId): self
    {
        return new self(
            code: $code,
            slug: array_key_exists('slug', $data) && $data['slug'] !== null && trim((string) $data['slug']) !== ''
                ? trim((string) $data['slug'])
                : null,
            fund_id: ! empty($data['fund_id']) ? (int) $data['fund_id'] : null,
            title: (string) ($data['title'] ?? ''),
            description: array_key_exists('description', $data) ? (trim((string) $data['description']) !== '' ? trim((string) $data['description']) : null) : null,
            content: (string) ($data['content'] ?? ''),
            start_date: ! empty($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: ! empty($data['end_date']) ? (string) $data['end_date'] : null,
            target_amount: isset($data['target_amount']) && $data['target_amount'] !== '' ? (float) $data['target_amount'] : null,
            status: (string) ($data['status'] ?? 'planned'),
            thumbnail: array_key_exists('thumbnail', $data) ? $data['thumbnail'] : null,
            banner: array_key_exists('banner', $data) ? $data['banner'] : null,
            content_setting: ! empty($data['content_setting']) && is_array($data['content_setting']) ? $data['content_setting'] : null,
            remove_thumbnail: ! empty($data['remove_thumbnail']) && ((int) $data['remove_thumbnail'] === 1 || $data['remove_thumbnail'] === true),
            remove_banner: ! empty($data['remove_banner']) && ((int) $data['remove_banner'] === 1 || $data['remove_banner'] === true),
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            type: (string) ($data['type'] ?? 'difficult_circumstances'),
            address: array_key_exists('address', $data) ? (! empty($data['address']) ? trim((string) $data['address']) : null) : null,
            tags: array_key_exists('tags', $data) && is_array($data['tags']) ? array_values(array_filter($data['tags'])) : null, operation: 'update');
    }
}
