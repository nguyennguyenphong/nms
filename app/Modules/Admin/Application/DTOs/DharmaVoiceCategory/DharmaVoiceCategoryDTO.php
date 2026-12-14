<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\DharmaVoiceCategory;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for DharmaVoiceCategory operations.
 */
class DharmaVoiceCategoryDTO extends BaseDTO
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
        return self::fromArray($data, $userId, id: null, createdBy: $userId, version: 1, operation: 'create');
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
            operation: 'update',
        );
    }

    /**
     * Convert the DTO to an array payload.
     *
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
            'version' => $this->operation === 'create' ? ($this->version ?? 1) : $this->version,
        ];

        if ($this->operation === 'create') {
            $payload['created_by'] = $this->createdBy;
        }

        return $payload;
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
        string $operation,
    ): self {
        return new self(
            id: $id,
            dharmaCategoryName: trim((string) ($data['dharma_category_name'] ?? '')),
            slug: self::normalizeNullableString($data['slug'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            description: isset($data['description']) ? (string) $data['description'] : null,
            updatedBy: $userId,
            createdBy: $createdBy,
            version: $version,
            operation: $operation,
        );
    }
}
