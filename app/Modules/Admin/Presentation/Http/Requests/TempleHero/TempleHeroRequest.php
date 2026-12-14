<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleHero;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleHeroRequest extends BaseFormRequest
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
            'menu_id' => 'nullable|integer',
            'display_type' => 'nullable|integer',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'background_image' => 'nullable|string',
            'background_color' => 'nullable|string',
            'text_color' => 'nullable|string',
            'source_type' => 'nullable|string',
            'source_limit' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'menu_id.required' => 'Trường Menu Id không được để trống.',
            'menu_id.integer' => 'Trường Menu Id phải là số nguyên.',
            'display_type.required' => 'Trường Display Type không được để trống.',
            'display_type.integer' => 'Trường Display Type phải là số nguyên.',
            'title.required' => 'Trường Title không được để trống.',
            'title.string' => 'Trường Title phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'background_image.required' => 'Trường Background Image không được để trống.',
            'background_image.string' => 'Trường Background Image phải là chuỗi ký tự.',
            'background_color.required' => 'Trường Background Color không được để trống.',
            'background_color.string' => 'Trường Background Color phải là chuỗi ký tự.',
            'text_color.required' => 'Trường Text Color không được để trống.',
            'text_color.string' => 'Trường Text Color phải là chuỗi ký tự.',
            'source_type.required' => 'Trường Source Type không được để trống.',
            'source_type.string' => 'Trường Source Type phải là chuỗi ký tự.',
            'source_limit.required' => 'Trường Source Limit không được để trống.',
            'source_limit.integer' => 'Trường Source Limit phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
        ];
    }
}
