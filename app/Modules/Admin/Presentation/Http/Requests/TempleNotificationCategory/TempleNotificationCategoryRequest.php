<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCategory;

use App\Modules\Admin\Presentation\Http\Requests\Concerns\AbstractCategoryRequest;

class TempleNotificationCategoryRequest extends AbstractCategoryRequest
{
    protected function nameField(): string
    {
        return 'notification_category_name';
    }

    protected function tableName(): string
    {
        return 'temple_notification_categories';
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->normalizeBooleanInputs(['is_active']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['parent_id'] = 'nullable|integer|exists:temple_notification_categories,id';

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
        ];
    }
}
