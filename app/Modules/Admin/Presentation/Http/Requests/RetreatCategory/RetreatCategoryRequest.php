<?php

namespace App\Modules\Admin\Presentation\Http\Requests\RetreatCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class RetreatCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'retreat_category_name.required' => 'Tên danh mục khóa tu không được để trống.',
            'retreat_category_name.min' => 'Tên danh mục khóa tu phải từ 2 ký tự trở lên.',
            'retreat_category_name.max' => 'Tên danh mục khóa tu không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là một chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'display_order.integer' => 'Thứ tự hiển thị phải là một số nguyên hợp lệ.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn 0.',
            'display_order.max' => 'Thứ tự hiển thị không được quá 9998.',
            'is_active.required' => 'Trạng thái hoạt động không được để trống.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
            'description.max' => 'Mô tả chi tiết không được vượt quá 2000 ký tự.',
        ];
    }

    private function storeRules(): array
    {
        return [
            'retreat_category_name' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|integer|in:0,1',
            'description' => 'nullable|string|max:2000',
        ];
    }

    private function updateRules(): array
    {
        return [
            'retreat_category_name' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|integer|in:0,1',
            'description' => 'nullable|string|max:2000',
            'version' => 'nullable|integer',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
