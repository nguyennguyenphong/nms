<?php

namespace App\Modules\Admin\Presentation\Http\Requests\DonationFund;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Validates donation fund store and update input.
 */
class DonationFundRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void {}

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fund_name.required' => 'Tên danh mục quỹ cúng dường không được để trống.',
            'fund_name.string' => 'Tên danh mục quỹ phải là một chuỗi ký tự hợp lệ.',
            'fund_name.min' => 'Tên danh mục quỹ cúng dường phải từ 3 ký tự trở lên.',
            'fund_name.max' => 'Tên danh mục quỹ cúng dường không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là một chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'is_active.required' => 'Trạng thái không được để trống.',
            'is_active.integer' => 'Trạng thái hoạt động phải là một số nguyên.',
            'is_active.in' => 'Trạng thái hoạt động được chọn không hợp lệ.',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên.',
            'display_order.min' => 'Thứ tự hiển thị phải lớn hơn hoặc bằng 1.',
            'display_order.max' => 'Thứ tự hiển thị không được vượt quá 9998.',
            'description.string' => 'Mô tả chi tiết phải là một chuỗi ký tự.',
            'description.max' => 'Mô tả chi tiết không được vượt quá 2000 ký tự.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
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
            'fund_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'goal_amount' => 'nullable|numeric|min:0',
            'raised_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
        ];
    }

    private function updateRules(): array
    {
        return [
            'fund_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'goal_amount' => 'nullable|numeric|min:0',
            'raised_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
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
