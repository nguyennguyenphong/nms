<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Bookmark
{
    private ?int $id;

    private ?int $user_id;

    private ?string $bookmarkable_type;

    private ?int $bookmarkable_id;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?int $user_id,
        ?string $bookmarkable_type,
        ?int $bookmarkable_id,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->bookmarkable_type = $bookmarkable_type;
        $this->bookmarkable_id = $bookmarkable_id;
        $this->created_at = $created_at;
    }

    public static function create(
        ?int $user_id,
        ?string $bookmarkable_type,
        ?int $bookmarkable_id
    ): self {
        return new self(
            0,
            $user_id,
            $bookmarkable_type,
            $bookmarkable_id,
            null
        );
    }

    public static function update(
        ?int $id,
        ?int $user_id,
        ?string $bookmarkable_type,
        ?int $bookmarkable_id
    ): self {
        return new self(
            $id,
            $user_id,
            $bookmarkable_type,
            $bookmarkable_id,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getBookmarkableType(): ?string
    {
        return $this->bookmarkable_type;
    }

    public function getBookmarkableId(): ?int
    {
        return $this->bookmarkable_id;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
