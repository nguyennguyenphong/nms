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
        string $commentable_type,
        int $commentable_id,
        int $user_id,
        ?int $parent_id,
        string $content,
        bool $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        bool $is_pinned,
        bool $is_spam,
        ?string $spam_reason,
        int $like_count,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->commentableType = $commentable_type;
        $this->commentableId = $commentable_id;
        $this->userId = $user_id;
        $this->parentId = $parent_id;
        $this->content = $content;
        $this->isApproved = $is_approved;
        $this->approvedBy = $approved_by;
        $this->approvedAt = $approved_at;
        $this->isPinned = $is_pinned;
        $this->isSpam = $is_spam;
        $this->spamReason = $spam_reason;
        $this->likeCount = $like_count;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?string $commentable_type,
        ?int $commentable_id,
        ?int $user_id,
        ?int $parent_id,
        ?string $content,
        ?bool $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?bool $is_pinned,
        ?bool $is_spam,
        ?string $spam_reason,
        ?int $like_count,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) $commentable_type,
            (int) $commentable_id,
            (int) $user_id,
            $parent_id,
            (string) $content,
            (bool) $is_approved,
            $approved_by,
            $approved_at,
            (bool) $is_pinned,
            (bool) $is_spam,
            $spam_reason,
            (int) $like_count,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $commentable_type,
        ?int $commentable_id,
        ?int $user_id,
        ?int $parent_id,
        ?string $content,
        ?bool $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?bool $is_pinned,
        ?bool $is_spam,
        ?string $spam_reason,
        ?int $like_count,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) $commentable_type,
            (int) $commentable_id,
            (int) $user_id,
            $parent_id,
            (string) $content,
            (bool) $is_approved,
            $approved_by,
            $approved_at,
            (bool) $is_pinned,
            (bool) $is_spam,
            $spam_reason,
            (int) $like_count,
            null,
            null,
            null,
            null,
            $updated_by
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
            commentable_type: (string) ($attributes['commentable_type'] ?? ''),
            commentable_id: (int) ($attributes['commentable_id'] ?? 0),
            user_id: (int) ($attributes['user_id'] ?? 0),
            parent_id: self::parseNullableInt($attributes['parent_id'] ?? null),
            content: (string) ($attributes['content'] ?? ''),
            is_approved: (bool) ($attributes['is_approved'] ?? false),
            approved_by: self::parseNullableInt($attributes['approved_by'] ?? null),
            approved_at: self::parseNullableCarbon($attributes['approved_at'] ?? null),
            is_pinned: (bool) ($attributes['is_pinned'] ?? false),
            is_spam: (bool) ($attributes['is_spam'] ?? false),
            spam_reason: self::normalizeNullableString($attributes['spam_reason'] ?? null),
            like_count: (int) ($attributes['like_count'] ?? 0),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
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
