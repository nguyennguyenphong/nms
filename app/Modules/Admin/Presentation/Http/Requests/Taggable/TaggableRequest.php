<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Taggable;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TaggableRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tag_id' => 'nullable|integer',
            'taggable_type' => 'nullable|string',
            'taggable_id' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'tag_id.required' => 'Trường Tag Id không được để trống.',
            'tag_id.integer' => 'Trường Tag Id phải là số nguyên.',
            'taggable_type.required' => 'Trường Taggable Type không được để trống.',
            'taggable_type.string' => 'Trường Taggable Type phải là chuỗi ký tự.',
            'taggable_id.required' => 'Trường Taggable Id không được để trống.',
            'taggable_id.integer' => 'Trường Taggable Id phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
