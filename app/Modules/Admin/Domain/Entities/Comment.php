<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Comment
{
    private ?int $id;

    private ?string $code;

    private ?string $commentable_type;

    private ?int $commentable_id;

    private ?int $user_id;

    private ?int $parent_id;

    private ?string $content;

    private ?int $is_approved;

    private ?int $approved_by;

    private ?Carbon $approved_at;

    private ?int $is_pinned;

    private ?int $is_spam;

    private ?string $spam_reason;

    private ?int $like_count;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $commentable_type,
        ?int $commentable_id,
        ?int $user_id,
        ?int $parent_id,
        ?string $content,
        ?int $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?int $is_pinned,
        ?int $is_spam,
        ?string $spam_reason,
        ?int $like_count,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->commentable_type = $commentable_type;
        $this->commentable_id = $commentable_id;
        $this->user_id = $user_id;
        $this->parent_id = $parent_id;
        $this->content = $content;
        $this->is_approved = $is_approved;
        $this->approved_by = $approved_by;
        $this->approved_at = $approved_at;
        $this->is_pinned = $is_pinned;
        $this->is_spam = $is_spam;
        $this->spam_reason = $spam_reason;
        $this->like_count = $like_count;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
    }

    public static function create(
        ?string $code,
        ?string $commentable_type,
        ?int $commentable_id,
        ?int $user_id,
        ?int $parent_id,
        ?string $content,
        ?int $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?int $is_pinned,
        ?int $is_spam,
        ?string $spam_reason,
        ?int $like_count,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            $code,
            $commentable_type,
            $commentable_id,
            $user_id,
            $parent_id,
            $content,
            $is_approved,
            $approved_by,
            $approved_at,
            $is_pinned,
            $is_spam,
            $spam_reason,
            $like_count,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $commentable_type,
        ?int $commentable_id,
        ?int $user_id,
        ?int $parent_id,
        ?string $content,
        ?int $is_approved,
        ?int $approved_by,
        ?Carbon $approved_at,
        ?int $is_pinned,
        ?int $is_spam,
        ?string $spam_reason,
        ?int $like_count,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            $code,
            $commentable_type,
            $commentable_id,
            $user_id,
            $parent_id,
            $content,
            $is_approved,
            $approved_by,
            $approved_at,
            $is_pinned,
            $is_spam,
            $spam_reason,
            $like_count,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getCommentableType(): ?string
    {
        return $this->commentable_type;
    }

    public function getCommentableId(): ?int
    {
        return $this->commentable_id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getIsApproved(): ?int
    {
        return $this->is_approved;
    }

    public function getApprovedBy(): ?int
    {
        return $this->approved_by;
    }

    public function getApprovedAt(): ?Carbon
    {
        return $this->approved_at;
    }

    public function getIsPinned(): ?int
    {
        return $this->is_pinned;
    }

    public function getIsSpam(): ?int
    {
        return $this->is_spam;
    }

    public function getSpamReason(): ?string
    {
        return $this->spam_reason;
    }

    public function getLikeCount(): ?int
    {
        return $this->like_count;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
