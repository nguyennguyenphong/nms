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
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        bool $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
        ?int $model_id = null,
        ?string $model_name = null,
        ?string $model_display_name = null
    ) {
        $this->id = $id;
        $this->modelId = $model_id;
        $this->name = $name;
        $this->slug = $slug;
        $this->type = $type;
        $this->description = $description;
        $this->htmlContent = $html_content;
        $this->cssContent = $css_content;
        $this->variables = $variables;
        $this->orientation = $orientation;
        $this->paperSize = $paper_size;
        $this->isActive = $is_active;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
        $this->modelName = $model_name;
        $this->modelDisplayName = $model_display_name;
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
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        bool $is_active,
        ?int $created_by,
        ?int $updated_by,
        ?int $model_id = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: 0,
            name: $name,
            slug: (string) $slug,
            type: $type,
            description: $description,
            html_content: $html_content,
            css_content: $css_content,
            variables: $variables,
            orientation: $orientation,
            paper_size: $paper_size,
            is_active: $is_active,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: $created_by,
            updated_by: $updated_by,
            model_id: $model_id
        );
    }

    public static function update(
        int $id,
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        bool $is_active,
        ?int $updated_by,
        ?int $model_id = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: $id,
            name: $name,
            slug: (string) $slug,
            type: $type,
            description: $description,
            html_content: $html_content,
            css_content: $css_content,
            variables: $variables,
            orientation: $orientation,
            paper_size: $paper_size,
            is_active: $is_active,
            deleted_at: null,
            created_at: null,
            updated_at: null,
            created_by: null,
            updated_by: $updated_by,
            model_id: $model_id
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
            html_content: (string) ($attributes['html_content'] ?? ''),
            css_content: isset($attributes['css_content']) ? (string) $attributes['css_content'] : null,
            variables: isset($attributes['variables']) && is_array($attributes['variables']) ? $attributes['variables'] : [],
            orientation: (string) ($attributes['orientation'] ?? 'portrait'),
            paper_size: (string) ($attributes['paper_size'] ?? 'A4'),
            is_active: (bool) ($attributes['is_active'] ?? true),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: self::normalizeNullableString($attributes['created_name'] ?? null),
            updated_name: self::normalizeNullableString($attributes['updated_name'] ?? null),
            model_id: self::parseNullableInt($attributes['model_id'] ?? null),
            model_name: self::normalizeNullableString($attributes['model_name'] ?? null),
            model_display_name: self::normalizeNullableString($attributes['model_display_name'] ?? null),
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
