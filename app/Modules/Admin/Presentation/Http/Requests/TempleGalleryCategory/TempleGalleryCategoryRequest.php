<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleGalleryCategory;

use App\Modules\Admin\Presentation\Http\Requests\Concerns\AbstractCategoryRequest;

class TempleGalleryCategoryRequest extends AbstractCategoryRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    protected function nameField(): string
    {
        return 'gallery_category_name';
    }

    protected function tableName(): string
    {
        return 'temple_gallery_categories';
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->normalizeBooleanInputs(['is_active', 'remove_cover_image']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['parent_id'] = 'nullable|integer|exists:temple_gallery_categories,id';
        $rules['cover_image'] = $this->hasFile('cover_image')
            ? 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB
            : 'nullable|string';

        if ($this->isUpdateRequest()) {
            $rules['remove_cover_image'] = 'nullable|boolean';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'parent_id.integer' => trans('admin.validation.integer'),
            'parent_id.exists' => trans('admin.validation.exists'),
            'cover_image.file' => trans('admin.validation.image'),
            'cover_image.image' => trans('admin.validation.image'),
            'cover_image.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'cover_image.max' => trans('admin.validation.maxFileSize', ['max' => '5MB']),
            'cover_image.string' => trans('admin.validation.string'),
            'remove_cover_image.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
