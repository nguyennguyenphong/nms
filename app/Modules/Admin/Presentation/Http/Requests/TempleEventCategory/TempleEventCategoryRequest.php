<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleEventCategory;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TempleEventCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'event_category_name' => $this->event_category_name,
            'slug' => $this->slug,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'description' => $this->description,
            'version' => $this->version,
        ]);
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
            'event_category_name.required' => 'Tên danh mục sự kiện không được để trống.',
            'event_category_name.string' => 'Tên danh mục phải là một chuỗi ký tự hợp lệ.',
            'event_category_name.min' => 'Tên danh mục sự kiện phải từ 5 ký tự trở lên.',
            'event_category_name.max' => 'Tên danh mục sự kiện không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là một chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'slug.unique' => 'Đường dẫn tĩnh đã tồn tại trong hệ thống.',
            'version.required' => 'Thiếu thông tin phiên bản dữ liệu. Vui lòng tải lại trang.',
            'version.integer' => 'Phiên bản dữ liệu không hợp lệ.',
            'version.min' => 'Phiên bản dữ liệu không hợp lệ.',
            'is_active.required' => 'Trạng thái không được để trống.',
            'is_active.boolean' => 'Trạng thái hoạt động không hợp lệ.',
            'is_active.in' => 'Trạng thái hoạt động được chọn không hợp lệ (chỉ nhận giá trị Kích hoạt hoặc Khóa).',
            'display_order.integer' => 'Thứ tự hiển thị phải là một số nguyên hợp lệ.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn 0.',
            'display_order.max' => 'Thứ tự hiển thị không được quá 9998.',
            'description.string' => 'Mô tả chi tiết phải là một chuỗi ký tự.',
            'description.max' => 'Mô tả chi tiết không được vượt quá 2000 ký tự.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->isUpdateRequest()) {
            $this->updateFailedValidation($validator);

            return;
        }

        $this->storeFailedValidation($validator);
    }

    private function storeRules(): array
    {
        return [
            'event_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_event_categories', 'slug')->whereNull('deleted_at'),
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
        ];
    }

    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            'event_category_name' => 'required|string|min:5|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('temple_event_categories', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'description' => 'nullable|string|max:2000',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = ! empty($errorArray)
            ? $errorArray[0]
            : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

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
        $message = ! empty($errorArray)
            ? $errorArray[0]
            : 'Dữ liệu chỉnh sửa không hợp lệ. Vui lòng kiểm tra lại.';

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
