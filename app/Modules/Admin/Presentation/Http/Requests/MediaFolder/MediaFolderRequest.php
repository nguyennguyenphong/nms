<?php

namespace App\Modules\Admin\Presentation\Http\Requests\MediaFolder;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class MediaFolderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_id' => 'nullable|integer',
            'name' => 'nullable|string',
            'slug' => 'nullable|string',
            'path' => 'nullable|string',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.required' => 'Trường Parent Id không được để trống.',
            'parent_id.integer' => 'Trường Parent Id phải là số nguyên.',
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
            'path.required' => 'Trường Path không được để trống.',
            'path.string' => 'Trường Path phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
