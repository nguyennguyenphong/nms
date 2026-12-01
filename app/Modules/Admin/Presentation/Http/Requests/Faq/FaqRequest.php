<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Faq;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class FaqRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => 'nullable|string',
            'question' => 'nullable|string',
            'answer' => 'nullable|string',
            'is_active' => 'nullable|integer',
            'display_order' => 'nullable|integer',
        ];
    }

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
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
            'display_order.required' => 'Trường Display Order không được để trống.',
            'display_order.integer' => 'Trường Display Order phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
