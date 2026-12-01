<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Donation;

use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/**
 * Form request for validating donation creation input.
 * Only donor_name and amount are mandatory.
 */
class DonationRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    private function storeRules(): array
    {
        return [
            'code' => 'nullable|string|max:50|unique:donations,code',
            'donor_name' => 'required|string|min:2|max:255',
            'amount' => 'required|numeric|min:1000',
            'fund_id' => 'required|integer|exists:donation_funds,id',
            'buddhist_id' => 'nullable|integer|exists:buddhists,id',
            'donor_phone' => 'nullable|string|max:20',
            'donor_email' => 'nullable|email|max:255',
            'is_anonymous' => 'nullable|boolean',
            'currency' => 'nullable|string|max:10',
            'payment_method' => ['nullable', 'max:50', Rule::enum(DonationPaymentMethod::class)],
            'payment_reference' => 'nullable|string|max:100',
            'dedication_note' => 'nullable|string',
            'related_event_id' => 'nullable|integer|exists:temple_events,id',
            'charity_activity_id' => 'nullable|integer|exists:charity_activities,id',
            'status' => ['nullable', Rule::enum(DonationStatus::class)],
            'receipt_issued' => 'nullable|boolean',
        ];
    }

    private function updateRules(): array
    {
        return [
            'donor_name' => 'required|string|min:2|max:255',
            'amount' => 'required|numeric|min:1000',
            'fund_id' => 'required|integer|exists:donation_funds,id',
            'buddhist_id' => 'nullable|integer|exists:buddhists,id',
            'donor_phone' => 'nullable|string|max:20',
            'donor_email' => 'nullable|email|max:255',
            'is_anonymous' => 'nullable|boolean',
            'currency' => 'nullable|string|max:10',
            'payment_method' => ['nullable', 'max:50', Rule::enum(DonationPaymentMethod::class)],
            'payment_reference' => 'nullable|string|max:100',
            'dedication_note' => 'nullable|string',
            'related_event_id' => 'nullable|integer|exists:temple_events,id',
            'charity_activity_id' => 'nullable|integer|exists:charity_activities,id',
            'status' => ['nullable', Rule::enum(DonationStatus::class)],
            'receipt_issued' => 'nullable|boolean',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'donor_name.required' => 'Họ tên người cúng dường không được để trống.',
            'donor_name.min' => 'Họ tên người cúng dường phải từ 2 ký tự trở lên.',
            'amount.required' => 'Số tiền cúng dường không được để trống.',
            'amount.numeric' => 'Số tiền cúng dường phải là một số.',
            'amount.min' => 'Số tiền cúng dường tối thiểu là 1.000 VNĐ.',
            'fund_id.required' => 'Vui lòng chọn quỹ cúng dường.',
            'fund_id.exists' => 'Quỹ cúng dường không tồn tại.',
            'charity_activity_id.exists' => 'Hoạt động thiện nguyện được chọn không tồn tại.',
            'related_event_id.exists' => 'Sự kiện được chọn không tồn tại.',
            'status.in' => 'Trạng thái giao dịch không hợp lệ.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'donor_name.required' => 'Họ tên người cúng dường không được để trống.',
            'donor_name.min' => 'Họ tên người cúng dường phải từ 2 ký tự trở lên.',
            'amount.required' => 'Số tiền cúng dường không được để trống.',
            'amount.numeric' => 'Số tiền cúng dường phải là một số.',
            'amount.min' => 'Số tiền cúng dường tối thiểu là 1.000 VNĐ.',
            'fund_id.required' => 'Vui lòng chọn quỹ cúng dường.',
            'fund_id.exists' => 'Quỹ cúng dường không tồn tại.',
            'charity_activity_id.exists' => 'Hoạt động thiện nguyện được chọn không tồn tại.',
            'related_event_id.exists' => 'Sự kiện được chọn không tồn tại.',
            'status.in' => 'Trạng thái giao dịch không hợp lệ.',
            'version.required' => 'Thiếu phiên bản dữ liệu cần cập nhật.',
            'version.integer' => 'Phiên bản dữ liệu không hợp lệ.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
