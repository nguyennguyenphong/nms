<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNewsCategory;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TempleNewsCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void {}

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'news_category_name.required' => 'Tên danh mục tin tức không được để trống.',
            'news_category_name.string' => 'Tên danh mục tin tức phải là một chuỗi ký tự hợp lệ.',
            'news_category_name.min' => 'Tên danh mục tin tức phải từ 3 ký tự trở lên.',
            'news_category_name.max' => 'Tên danh mục tin tức không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là một chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'is_active.required' => 'Trạng thái không được để trống.',
            'is_active.integer' => 'Trạng thái hoạt động phải là một số nguyên.',
            'is_active.in' => 'Trạng thái hoạt động được chọn không hợp lệ (chỉ nhận giá trị Hiển thị hoặc Ẩn).',
            'display_order.integer' => 'Thứ tự hiển thị phải là một số nguyên hợp lệ.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn 0.',
            'display_order.max' => 'Thứ tự hiển thị không được quá 9998.',
            'description.string' => 'Mô tả chi tiết phải là một chuỗi ký tự.',
            'description.max' => 'Mô tả chi tiết không được vượt quá 2000 ký tự.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        return $this->isUpdateRequest()
            ? $this->updateFailedValidation($validator)
            : $this->storeFailedValidation($validator);
    }

    private function storeRules(): array
    {
        return [
            'news_category_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
        ];
    }

    private function updateRules(): array
    {
        return [
            'news_category_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
            'version' => 'nullable|integer',
        ];
    }

    private function storeFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $message,
                ])
        );
    }

    private function updateFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu chỉnh sửa không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $message,
                ])
        );
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
