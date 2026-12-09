<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class TempleNotificationCategory
{
    private AuditMetadata $audit;

    private function __construct(
        private int $id,
        private ?int $parent_id,
        private string $notification_category_name,
        private string $slug,
        private ?string $description,
        private int $display_order,
        private int $version,
        private bool $is_active,
        private int $depth_level = 1,
        ?AuditMetadata $audit = null,
        private ?string $created_name = null,
        private ?string $updated_name = null,
        private ?string $parent_name = null,
    ) {
        $this->audit = $audit ?? new AuditMetadata;
        $this->validate();
    }

    public static function create(
        ?int $parent_id,
        string $notification_category_name,
        string $slug = '',
        ?string $description = null,
        int $display_order = 1,
        bool $is_active = true,
        ?int $created_by = null,
        ?int $updated_by = null,
        int $version = 1,
        int $depth_level = 1,
    ): self {
        return new self(
            id: 0,
            parent_id: $parent_id,
            notification_category_name: trim($notification_category_name),
            slug: trim($slug),
            description: $description,
            display_order: $display_order,
            version: $version,
            is_active: $is_active,
            depth_level: $depth_level,
            audit: new AuditMetadata(
                createdBy: $created_by,
                updatedBy: $updated_by,
            ),
        );
    }

    public static function fromPersistence(
        int $id,
        ?int $parent_id,
        string $notification_category_name,
        string $slug,
        ?string $description,
        int $display_order,
        int $version,
        bool $is_active,
        int $depth_level = 1,
        ?Carbon $created_at = null,
        ?Carbon $updated_at = null,
        ?Carbon $deleted_at = null,
        ?int $created_by = null,
        ?int $updated_by = null,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?string $parent_name = null,
    ): self {
        return new self(
            id: $id,
            parent_id: $parent_id,
            notification_category_name: $notification_category_name,
            slug: $slug,
            description: $description,
            display_order: $display_order,
            version: $version,
            is_active: $is_active,
            depth_level: $depth_level,
            audit: new AuditMetadata(
                deletedAt: $deleted_at,
                createdAt: $created_at,
                updatedAt: $updated_at,
                createdBy: $created_by,
                updatedBy: $updated_by,
            ),
            created_name: $created_name,
            updated_name: $updated_name,
            parent_name: $parent_name,
        );
    }

    public function applyUpdate(
        ?int $parent_id,
        string $notification_category_name,
        ?string $description,
        bool $is_active,
        int $display_order,
        int $depth_level,
        string $slug,
        ?int $updated_by,
        ?int $version = null,
    ): void {
        $this->parent_id = $parent_id;
        $this->notification_category_name = trim($notification_category_name);
        $this->description = $description;
        $this->is_active = $is_active;
        $this->display_order = $display_order;
        $this->depth_level = $depth_level;
        $this->slug = trim($slug);
        $this->audit = new AuditMetadata(
            deletedAt: $this->audit->getDeletedAt(),
            createdAt: $this->audit->getCreatedAt(),
            updatedAt: $this->audit->getUpdatedAt(),
            createdBy: $this->audit->getCreatedBy(),
            updatedBy: $updated_by,
        );

        if ($version !== null) {
            $this->version = $version;
        }

        $this->validate();
    }

    private function validate(): void
    {
        if (mb_strlen($this->notification_category_name) < 2) {
            throw new BusinessException('Tên danh mục thông báo phải có ít nhất 2 ký tự.');
        }

        if ($this->display_order < 0 || $this->display_order > 9998) {
            throw new BusinessException('Thứ tự hiển thị phải từ 0 đến 9998.');
        }

        if ($this->depth_level < 1 || $this->depth_level > 3) {
            throw new BusinessException('Cấp độ danh mục thông báo chỉ được phép từ 1 đến 3.');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function getNotificationCategoryName(): string
    {
        return $this->notification_category_name;
    }

    public function getSlug(): string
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

    public function getIsActive(): bool
    {
        return $this->is_active;
    }

    public function getDepthLevel(): int
    {
        return $this->depth_level;
    }

    public function getAudit(): AuditMetadata
    {
        return $this->audit;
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
        return $this->created_name;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getParentName(): ?string
    {
        return $this->parent_name;
    }
}
