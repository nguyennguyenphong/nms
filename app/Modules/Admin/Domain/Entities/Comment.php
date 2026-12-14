<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class Comment extends BaseEntity
{
    use HasAuditMetadata;

    private string $commentableType;

    private int $commentableId;

    private int $userId;

    private ?int $parentId;

    private string $content;

    private bool $isApproved;

    private ?int $approvedBy;

    private ?Carbon $approvedAt;

    private bool $isPinned;

    private bool $isSpam;

    private ?string $spamReason;

    private int $likeCount;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $commentableType,
        int $commentableId,
        int $userId,
        ?int $parentId,
        string $content,
        bool $isApproved,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        bool $isPinned,
        bool $isSpam,
        ?string $spamReason,
        int $likeCount,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->commentableType = $commentableType;
        $this->commentableId = $commentableId;
        $this->userId = $userId;
        $this->parentId = $parentId;
        $this->content = $content;
        $this->isApproved = $isApproved;
        $this->approvedBy = $approvedBy;
        $this->approvedAt = $approvedAt;
        $this->isPinned = $isPinned;
        $this->isSpam = $isSpam;
        $this->spamReason = $spamReason;
        $this->likeCount = $likeCount;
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
        ?string $commentableType,
        ?int $commentableId,
        ?int $userId,
        ?int $parentId,
        ?string $content,
        ?bool $isApproved,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        ?bool $isPinned,
        ?bool $isSpam,
        ?string $spamReason,
        ?int $likeCount,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) $commentableType,
            (int) $commentableId,
            (int) $userId,
            $parentId,
            (string) $content,
            (bool) $isApproved,
            $approvedBy,
            $approvedAt,
            (bool) $isPinned,
            (bool) $isSpam,
            $spamReason,
            (int) $likeCount,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $commentableType,
        ?int $commentableId,
        ?int $userId,
        ?int $parentId,
        ?string $content,
        ?bool $isApproved,
        ?int $approvedBy,
        ?Carbon $approvedAt,
        ?bool $isPinned,
        ?bool $isSpam,
        ?string $spamReason,
        ?int $likeCount,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) $commentableType,
            (int) $commentableId,
            (int) $userId,
            $parentId,
            (string) $content,
            (bool) $isApproved,
            $approvedBy,
            $approvedAt,
            (bool) $isPinned,
            (bool) $isSpam,
            $spamReason,
            (int) $likeCount,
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
            commentableType: (string) ($attributes['commentable_type'] ?? ''),
            commentableId: (int) ($attributes['commentable_id'] ?? 0),
            userId: (int) ($attributes['user_id'] ?? 0),
            parentId: self::parseNullableInt($attributes['parent_id'] ?? null),
            content: (string) ($attributes['content'] ?? ''),
            isApproved: (bool) ($attributes['is_approved'] ?? false),
            approvedBy: self::parseNullableInt($attributes['approved_by'] ?? null),
            approvedAt: self::parseNullableCarbon($attributes['approved_at'] ?? null),
            isPinned: (bool) ($attributes['is_pinned'] ?? false),
            isSpam: (bool) ($attributes['is_spam'] ?? false),
            spamReason: self::normalizeNullableString($attributes['spam_reason'] ?? null),
            likeCount: (int) ($attributes['like_count'] ?? 0),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
        );
    }

    public function getCommentableType(): string
    {
        return $this->commentableType;
    }

    public function getCommentableId(): int
    {
        return $this->commentableId;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getIsApproved(): bool
    {
        return $this->isApproved;
    }

    public function getApprovedBy(): ?int
    {
        return $this->approvedBy;
    }

    public function getApprovedAt(): ?Carbon
    {
        return $this->approvedAt;
    }

    public function getIsPinned(): bool
    {
        return $this->isPinned;
    }

    public function getIsSpam(): bool
    {
        return $this->isSpam;
    }

    public function getSpamReason(): ?string
    {
        return $this->spamReason;
    }

    public function getLikeCount(): int
    {
        return $this->likeCount;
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
