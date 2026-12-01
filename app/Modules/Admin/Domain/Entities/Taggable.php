<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class Taggable
{
    private ?int $id;

    private ?int $tag_id;

    private ?string $taggable_type;

    private ?int $taggable_id;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    public function __construct(
        ?int $id,
        ?int $tag_id,
        ?string $taggable_type,
        ?int $taggable_id,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at
    ) {
        $this->id = $id;
        $this->tag_id = $tag_id;
        $this->taggable_type = $taggable_type;
        $this->taggable_id = $taggable_id;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function create(
        ?int $tag_id,
        ?string $taggable_type,
        ?int $taggable_id
    ): self {
        return new self(
            0,
            $tag_id,
            $taggable_type,
            $taggable_id,
            null,
            null,
            null
        );
    }

    public static function update(
        ?int $id,
        ?int $tag_id,
        ?string $taggable_type,
        ?int $taggable_id
    ): self {
        return new self(
            $id,
            $tag_id,
            $taggable_type,
            $taggable_id,
            null,
            null,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTagId(): ?int
    {
        return $this->tag_id;
    }

    public function getTaggableType(): ?string
    {
        return $this->taggable_type;
    }

    public function getTaggableId(): ?int
    {
        return $this->taggable_id;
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
}
