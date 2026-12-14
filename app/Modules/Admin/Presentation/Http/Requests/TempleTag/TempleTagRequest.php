<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleTag;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleTagRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string',
            'slug' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
        ];
    }
}
