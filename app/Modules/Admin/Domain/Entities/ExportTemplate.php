<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasActiveState;
use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class ExportTemplate extends BaseEntity
{
    use HasActiveState;
    use HasAuditMetadata;

    private ?int $modelId;

    private string $name;

    private string $slug;

    private string $type;

    private ?string $description;

    private string $htmlContent;

    private ?string $cssContent;

    private array $variables;

    private string $orientation;

    private string $paperSize;

    private ?string $createdName;

    private ?string $updatedName;

    private ?string $modelName;

    private ?string $modelDisplayName;

    public function __construct(
        int $id,
        string $name,
        string $slug,
        string $type,
        ?string $description,
        string $htmlContent,
        ?string $cssContent,
        array $variables,
        string $orientation,
        string $paperSize,
        bool $isActive,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
        ?int $modelId = null,
        ?string $modelName = null,
        ?string $modelDisplayName = null
    ) {
        $this->id = $id;
        $this->modelId = $modelId;
        $this->name = $name;
        $this->slug = $slug;
        $this->type = $type;
        $this->description = $description;
        $this->htmlContent = $htmlContent;
        $this->cssContent = $cssContent;
        $this->variables = $variables;
        $this->orientation = $orientation;
        $this->paperSize = $paperSize;
        $this->isActive = $isActive;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
        $this->modelName = $modelName;
        $this->modelDisplayName = $modelDisplayName;
    }

    private static function validateBusinessLogic(string $name, ?string $slug): void
    {
        if (empty(trim($name))) {
            throw new BusinessException('Tên mẫu xuất bản không được để trống');
        }
    }

    public static function create(
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $htmlContent,
        ?string $cssContent,
        array $variables,
        string $orientation,
        string $paperSize,
        bool $isActive,
        ?int $createdBy,
        ?int $updatedBy,
        ?int $modelId = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: 0,
            name: $name,
            slug: (string) $slug,
            type: $type,
            description: $description,
            htmlContent: $htmlContent,
            cssContent: $cssContent,
            variables: $variables,
            orientation: $orientation,
            paperSize: $paperSize,
            isActive: $isActive,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
            modelId: $modelId
        );
    }

    public static function update(
        int $id,
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $htmlContent,
        ?string $cssContent,
        array $variables,
        string $orientation,
        string $paperSize,
        bool $isActive,
        ?int $updatedBy,
        ?int $modelId = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: $id,
            name: $name,
            slug: (string) $slug,
            type: $type,
            description: $description,
            htmlContent: $htmlContent,
            cssContent: $cssContent,
            variables: $variables,
            orientation: $orientation,
            paperSize: $paperSize,
            isActive: $isActive,
            deletedAt: null,
            createdAt: null,
            updatedAt: null,
            createdBy: null,
            updatedBy: $updatedBy,
            modelId: $modelId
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
            name: (string) ($attributes['name'] ?? ''),
            slug: (string) ($attributes['slug'] ?? ''),
            type: (string) ($attributes['type'] ?? ''),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            htmlContent: (string) ($attributes['html_content'] ?? ''),
            cssContent: isset($attributes['css_content']) ? (string) $attributes['css_content'] : null,
            variables: isset($attributes['variables']) && is_array($attributes['variables']) ? $attributes['variables'] : [],
            orientation: (string) ($attributes['orientation'] ?? 'portrait'),
            paperSize: (string) ($attributes['paper_size'] ?? 'A4'),
            isActive: (bool) ($attributes['is_active'] ?? true),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: self::normalizeNullableString($attributes['created_name'] ?? null),
            updatedName: self::normalizeNullableString($attributes['updated_name'] ?? null),
            modelId: self::parseNullableInt($attributes['model_id'] ?? null),
            modelName: self::normalizeNullableString($attributes['model_name'] ?? null),
            modelDisplayName: self::normalizeNullableString($attributes['model_display_name'] ?? null),
        );
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getHtmlContent(): string
    {
        return $this->htmlContent;
    }

    public function getCssContent(): ?string
    {
        return $this->cssContent;
    }

    public function getVariables(): array
    {
        return $this->variables;
    }

    public function getOrientation(): string
    {
        return $this->orientation;
    }

    public function getPaperSize(): string
    {
        return $this->paperSize;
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

    public function getModelId(): ?int
    {
        return $this->modelId;
    }

    public function getModelName(): ?string
    {
        return $this->modelName;
    }

    public function getModelDisplayName(): ?string
    {
        return $this->modelDisplayName;
    }
}
