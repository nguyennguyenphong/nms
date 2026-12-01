<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Like
{
    private ?int $id;

    private ?string $likeable_type;

    private ?int $likeable_id;

    private ?int $user_id;

    private ?string $reaction_type;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?string $likeable_type,
        ?int $likeable_id,
        ?int $user_id,
        ?string $reaction_type,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->likeable_type = $likeable_type;
        $this->likeable_id = $likeable_id;
        $this->user_id = $user_id;
        $this->reaction_type = $reaction_type;
        $this->created_at = $created_at;
    }

    public static function create(
        ?string $likeable_type,
        ?int $likeable_id,
        ?int $user_id,
        ?string $reaction_type
    ): self {
        return new self(
            0,
            $likeable_type,
            $likeable_id,
            $user_id,
            $reaction_type,
            null
        );
    }

    public static function update(
        ?int $id,
        ?string $likeable_type,
        ?int $likeable_id,
        ?int $user_id,
        ?string $reaction_type
    ): self {
        return new self(
            $id,
            $likeable_type,
            $likeable_id,
            $user_id,
            $reaction_type,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLikeableType(): ?string
    {
        return $this->likeable_type;
    }

    public function getLikeableId(): ?int
    {
        return $this->likeable_id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getReactionType(): ?string
    {
        return $this->reaction_type;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
