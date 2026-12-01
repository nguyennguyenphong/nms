<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleTag;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleTagRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'nullable|string',
            'slug' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
