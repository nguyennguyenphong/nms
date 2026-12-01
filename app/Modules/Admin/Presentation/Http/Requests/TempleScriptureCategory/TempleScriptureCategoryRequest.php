<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleScriptureCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TempleScriptureCategoryRequest extends BaseFormRequest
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
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    protected function failedValidation(Validator $validator)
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

    private function storeRules(): array
    {
        return [
            'scripture_category_name' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'parent_id' => 'nullable|integer|exists:temple_scripture_categories,id',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|integer|in:0,1',
        ];
    }

    private function updateRules(): array
    {
        return [
            'scripture_category_name' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'parent_id' => 'nullable|integer|exists:temple_scripture_categories,id',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'is_active' => 'required|integer|in:0,1',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'scripture_category_name.required' => 'Vui lòng nhập tên danh mục kinh sách.',
            'scripture_category_name.string' => 'Tên danh mục kinh sách phải là chuỗi ký tự.',
            'scripture_category_name.min' => 'Tên danh mục kinh sách phải có ít nhất 2 ký tự.',
            'scripture_category_name.max' => 'Tên danh mục kinh sách không được quá 255 ký tự.',
            'slug.string' => 'Slug phải là chuỗi ký tự.',
            'slug.max' => 'Slug không được quá 255 ký tự.',
            'parent_id.exists' => 'Danh mục cha được chọn không tồn tại.',
            'description.string' => 'Mô tả phải là chuỗi ký tự.',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn 0.',
            'display_order.max' => 'Thứ tự hiển thị không được quá 9998.',
            'is_active.required' => 'Vui lòng chọn trạng thái hoạt động.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'scripture_category_name.required' => 'Vui lòng nhập tên danh mục kinh sách.',
            'scripture_category_name.string' => 'Tên danh mục kinh sách phải là chuỗi ký tự.',
            'scripture_category_name.min' => 'Tên danh mục kinh sách phải có ít nhất 2 ký tự.',
            'scripture_category_name.max' => 'Tên danh mục kinh sách không được quá 255 ký tự.',
            'slug.string' => 'Slug phải là chuỗi ký tự.',
            'slug.max' => 'Slug không được quá 255 ký tự.',
            'parent_id.exists' => 'Danh mục cha được chọn không tồn tại.',
            'description.string' => 'Mô tả phải là chuỗi ký tự.',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn 0.',
            'display_order.max' => 'Thứ tự hiển thị không được quá 9998.',
            'is_active.required' => 'Vui lòng chọn trạng thái hoạt động.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
            'version.required' => 'Phiên bản không được để trống.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
