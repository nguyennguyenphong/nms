<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class Faq extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private ?string $category;

    private string $question;

    private string $answer;

    private int $displayOrder;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        ?string $category,
        string $question,
        string $answer,
        bool $isActive,
        int $displayOrder,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->category = $category;
        $this->question = $question;
        $this->answer = $answer;
        $this->isActive = $isActive;
        $this->displayOrder = $displayOrder;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?string $category,
        ?string $question,
        ?string $answer,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            $category,
            (string) $question,
            (string) $answer,
            (bool) $isActive,
            (int) $displayOrder,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $category,
        ?string $question,
        ?string $answer,
        ?bool $isActive,
        ?int $displayOrder,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            $category,
            (string) $question,
            (string) $answer,
            (bool) $isActive,
            (int) $displayOrder,
            null,
            null,
            null,
            null,
            $updatedBy
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            category: self::normalizeNullableString($attributes['category'] ?? null),
            question: (string) ($attributes['question'] ?? ''),
            answer: (string) ($attributes['answer'] ?? ''),
            isActive: (bool) ($attributes['is_active'] ?? true),
            displayOrder: (int) ($attributes['display_order'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function getQuestion(): string
    {
        return $this->question;
    }

    public function getAnswer(): string
    {
        return $this->answer;
    }

    public function getDisplayOrder(): int
    {
        return $this->displayOrder;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
