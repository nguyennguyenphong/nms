<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class DharmaVoiceCategory
{
    private ?int $id;


    private string $dharma_category_name;

    private ?string $slug;

    private ?string $description;

    private int $display_order;

    private int $is_active;

    private int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;


    private ?string $updated_name;


    public function __construct(
        ?int $id,
        string $dharma_category_name,
        ?string $slug,
        ?string $description,
        int $display_order,
        int $is_active,
        int $version = 1,
        ?Carbon $deleted_at = null,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->dharma_category_name = $dharma_category_name;
        $this->slug = $slug;
        $this->description = $description;
        $this->display_order = $display_order;
        $this->is_active = $is_active;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
    }

    private static function validateBusinessLogic(string $name): void
    {
        if (empty(trim($name))) {
            throw new BusinessException('Tên danh mục pháp âm không được để trống');
        }
    }

    public static function create(
        string $dharma_category_name,
        ?string $slug,
        ?string $description,
        int $display_order,
        int $is_active,
        ?int $created_by,
        ?int $updated_by,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharma_category_name);

        return new self(
            id: null,
            dharma_category_name: $dharma_category_name,
            slug: $slug,
            description: $description,
            display_order: $display_order,
            is_active: $is_active,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by
        );
    }

    public static function update(
        ?int $id,
        string $dharma_category_name,
        ?string $slug,
        ?string $description,
        int $display_order,
        int $is_active,
        ?int $updated_by,
        int $version = 1
    ): self {
        self::validateBusinessLogic($dharma_category_name);

        return new self(
            id: $id,
            dharma_category_name: $dharma_category_name,
            slug: $slug,
            description: $description,
            display_order: $display_order,
            is_active: $is_active,
            version: $version,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDharmaCategoryName(): string
    {
        return $this->dharma_category_name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDisplayOrder(): int
    {
        return $this->display_order;
    }

    public function getIsActive(): int
    {
        return $this->is_active;
    }

    public function getVersion(): int
    {
        return $this->version;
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

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

}
