<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\DharmaVoiceCategory;

/**
 * Data transfer object for DharmaVoiceCategory operations.
 */
class DharmaVoiceCategoryDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $dharmaCategoryName,
        public readonly ?string $slug,
        public readonly bool $isActive,
        public readonly ?int $displayOrder,
        public readonly ?string $description,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create',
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
            dharmaCategoryName: trim((string) ($data['dharma_category_name'] ?? '')),
            slug: ! empty($data['slug']) ? trim((string) $data['slug']) : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            displayOrder: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            updatedBy: $userId,
            createdBy: $userId,
            version: 1,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        $description = $data['description'] ?? null;
        $description = $description !== null ? (string) $description : null;

        return new self(
            id: $id,
            dharmaCategoryName: trim((string) ($data['dharma_category_name'] ?? '')),
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? trim((string) $data['slug']) : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            displayOrder: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            updatedBy: $userId,
            version: isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : null,
            operation: 'update',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'id' => $this->id,
            'dharma_category_name' => $this->dharmaCategoryName,
            'slug' => $this->slug,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'description' => $this->description,
            'updated_by' => $this->updatedBy,
        ];

        if ($this->operation === 'create') {
            $payload['created_by'] = $this->createdBy;
            $payload['version'] = $this->version ?? 1;
        } else {
            $payload['version'] = $this->version;
        }

        return $payload;
    }
}
