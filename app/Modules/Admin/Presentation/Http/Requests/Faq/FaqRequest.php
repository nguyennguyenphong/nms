<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Faq;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class FaqRequest extends BaseFormRequest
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
            'category' => 'nullable|string',
            'question' => 'nullable|string',
            'answer' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Trường Category không được để trống.',
            'category.string' => 'Trường Category phải là chuỗi ký tự.',
            'question.required' => 'Trường Question không được để trống.',
            'question.string' => 'Trường Question phải là chuỗi ký tự.',
            'answer.required' => 'Trường Answer không được để trống.',
            'answer.string' => 'Trường Answer phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
            'display_order.required' => 'Trường Display Order không được để trống.',
            'display_order.integer' => 'Trường Display Order phải là số nguyên.',
        ];
    }
}
