<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Page;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PageRequest extends BaseFormRequest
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
            'title' => 'nullable|string',
            'slug' => 'nullable|string',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'is_system' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Trường Title không được để trống.',
            'title.string' => 'Trường Title phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
            'content.required' => 'Trường Content không được để trống.',
            'content.string' => 'Trường Content phải là chuỗi ký tự.',
            'meta_title.required' => 'Trường Meta Title không được để trống.',
            'meta_title.string' => 'Trường Meta Title phải là chuỗi ký tự.',
            'meta_description.required' => 'Trường Meta Description không được để trống.',
            'meta_description.string' => 'Trường Meta Description phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
            'is_system.required' => 'Trường Is System không được để trống.',
            'is_system.integer' => 'Trường Is System phải là số nguyên.',
        ];
    }
}
