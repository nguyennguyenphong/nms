<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRule;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TempleRuleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'motto' => $this->filled('motto') ? trim($this->input('motto')) : null,
            'note' => $this->filled('note') ? trim($this->input('note')) : null,
            'is_active' => $this->normalizeBooleanInput($this->input('is_active', true)),
            'display_order' => $this->has('display_order') ? (int) $this->input('display_order') : 1,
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
            'motto.required' => 'Khẩu hiệu nội quy không được để trống.',
            'motto.max' => 'Khẩu hiệu không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả tổng quan vượt quá giới hạn ký tự cho phép.',
            'preamble.required' => 'Lời mở đầu nội quy không được để trống.',
            'general_regulations.required' => 'Quy định chung không được để trống.',
            'retreatant_rules.required' => 'Nội quy dành cho khóa sinh không được để trống.',
            'note.max' => 'Ghi chú phụ không được vượt quá 255 ký tự.',
            'schedule_content.required' => 'Nội dung khung thời gian biểu không được để trống.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên hợp lệ.',
        ];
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
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function storeRules(): array
    {
        return [
            'motto' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            'preamble' => 'required|string',
            'general_regulations' => 'required|string',
            'retreatant_rules' => 'required|string',
            'note' => 'nullable|string|max:255',
            'schedule_content' => 'required|string',
            'prohibited_items' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:1|max:9999',
        ];
    }

    private function updateRules(): array
    {
        $ruleId = $this->route('id') ?? $this->input('id');

        return [
            'motto' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            'preamble' => 'required|string',
            'general_regulations' => 'required|string',
            'retreatant_rules' => 'required|string',
            'note' => 'nullable|string|max:255',
            'schedule_content' => 'required|string',
            'prohibited_items' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:1|max:9999',
            'version' => 'required|integer|min:1',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
