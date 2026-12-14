<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\EventRegistration;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class EventRegistrationRequest extends BaseFormRequest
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
            'registrable_type' => 'nullable|string',
            'registrable_id' => 'nullable|integer',
            'buddhist_id' => 'nullable|integer',
            'full_name' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|string|email',
            'number_of_guests' => 'nullable|integer',
            'special_request' => 'nullable|string',
            'status' => 'nullable|string',
            'approved_by' => 'nullable|integer',
            'approved_at' => 'nullable|string',
            'checked_in_at' => 'nullable|string',
            'payment_required' => 'nullable|integer',
            'donation_id' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'registrable_type.required' => 'Trường Registrable Type không được để trống.',
            'registrable_type.string' => 'Trường Registrable Type phải là chuỗi ký tự.',
            'registrable_id.required' => 'Trường Registrable Id không được để trống.',
            'registrable_id.integer' => 'Trường Registrable Id phải là số nguyên.',
            'buddhist_id.required' => 'Trường Buddhist Id không được để trống.',
            'buddhist_id.integer' => 'Trường Buddhist Id phải là số nguyên.',
            'full_name.required' => 'Trường Full Name không được để trống.',
            'full_name.string' => 'Trường Full Name phải là chuỗi ký tự.',
            'phone.required' => 'Trường Phone không được để trống.',
            'phone.string' => 'Trường Phone phải là chuỗi ký tự.',
            'email.required' => 'Trường Email không được để trống.',
            'email.string' => 'Trường Email phải là chuỗi ký tự.',
            'email.email' => 'Trường Email phải là địa chỉ email hợp lệ.',
            'number_of_guests.required' => 'Trường Number Of Guests không được để trống.',
            'number_of_guests.integer' => 'Trường Number Of Guests phải là số nguyên.',
            'special_request.required' => 'Trường Special Request không được để trống.',
            'special_request.string' => 'Trường Special Request phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'approved_by.required' => 'Trường Approved By không được để trống.',
            'approved_by.integer' => 'Trường Approved By phải là số nguyên.',
            'approved_at.required' => 'Trường Approved At không được để trống.',
            'approved_at.string' => 'Trường Approved At phải là chuỗi ký tự.',
            'checked_in_at.required' => 'Trường Checked In At không được để trống.',
            'checked_in_at.string' => 'Trường Checked In At phải là chuỗi ký tự.',
            'payment_required.required' => 'Trường Payment Required không được để trống.',
            'payment_required.integer' => 'Trường Payment Required phải là số nguyên.',
            'donation_id.required' => 'Trường Donation Id không được để trống.',
            'donation_id.integer' => 'Trường Donation Id phải là số nguyên.',
        ];
    }
}
