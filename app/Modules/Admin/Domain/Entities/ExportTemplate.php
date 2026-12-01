<?php

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

class ExportTemplate
{
    private int $id;

    private ?int $model_id;

    private ?string $code;

    private string $name;

    private ?string $slug;

    private string $type;

    private ?string $description;

    private string $html_content;

    private ?string $css_content;

    private array $variables;

    private string $orientation;

    private string $paper_size;

    private int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $updated_name;

    private ?string $model_name;

    private ?string $model_display_name;

    public function __construct(
        int $id,
        ?string $code,
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        int $is_active,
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
        $this->model_id = $model_id;
        $this->code = $code;
        $this->name = $name;
        $this->slug = $slug;
        $this->type = $type;
        $this->description = $description;
        $this->html_content = $html_content;
        $this->css_content = $css_content;
        $this->variables = $variables;
        $this->orientation = $orientation;
        $this->paper_size = $paper_size;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->updated_name = $updated_name;
        $this->model_name = $model_name;
        $this->model_display_name = $model_display_name;
    }

    private static function validateBusinessLogic(string $name, ?string $slug): void
    {
        if (empty(trim($name))) {
            throw new BusinessException('Tên mẫu xuất bản không được để trống');
        }
    }

    public static function create(
        ?string $code,
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        int $is_active,
        ?int $created_by,
        ?int $updated_by,
        ?int $model_id = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: 0,
            code: $code,
            name: $name,
            slug: $slug,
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
        ?string $code,
        string $name,
        ?string $slug,
        string $type,
        ?string $description,
        string $html_content,
        ?string $css_content,
        array $variables,
        string $orientation,
        string $paper_size,
        int $is_active,
        ?int $updated_by,
        ?int $model_id = null
    ): self {
        self::validateBusinessLogic($name, $slug);

        return new self(
            id: $id,
            code: $code,
            name: $name,
            slug: $slug,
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

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSlug(): ?string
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
        return $this->html_content;
    }

    public function getCssContent(): ?string
    {
        return $this->css_content;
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
        return $this->paper_size;
    }

    public function getIsActive(): int
    {
        return $this->is_active;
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

    public function getModelId(): ?int
    {
        return $this->model_id;
    }

    public function getModelName(): ?string
    {
        return $this->model_name;
    }

    public function getModelDisplayName(): ?string
    {
        return $this->model_display_name;
    }
}
