<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PrayerRequest;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PrayerRequestRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_public']);
    }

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
            'requester_buddhist_id' => 'nullable|integer',
            'requester_name' => 'nullable|string',
            'requester_phone' => 'nullable|string',
            'requester_email' => 'nullable|string',
            'request_type' => 'nullable|string',
            'content' => 'nullable|string',
            'is_public' => 'nullable|boolean',
            'status' => 'nullable|string',
            'scheduled_date' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'requester_buddhist_id.required' => 'Trường Requester Buddhist Id không được để trống.',
            'requester_buddhist_id.integer' => 'Trường Requester Buddhist Id phải là số nguyên.',
            'requester_name.required' => 'Trường Requester Name không được để trống.',
            'requester_name.string' => 'Trường Requester Name phải là chuỗi ký tự.',
            'requester_phone.required' => 'Trường Requester Phone không được để trống.',
            'requester_phone.string' => 'Trường Requester Phone phải là chuỗi ký tự.',
            'requester_email.required' => 'Trường Requester Email không được để trống.',
            'requester_email.string' => 'Trường Requester Email phải là chuỗi ký tự.',
            'request_type.required' => 'Trường Request Type không được để trống.',
            'request_type.string' => 'Trường Request Type phải là chuỗi ký tự.',
            'content.required' => 'Trường Content không được để trống.',
            'content.string' => 'Trường Content phải là chuỗi ký tự.',
            'is_public.required' => 'Trường Is Public không được để trống.',
            'is_public.boolean' => 'Trường Is Public phải là boolean.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'scheduled_date.required' => 'Trường Scheduled Date không được để trống.',
            'scheduled_date.string' => 'Trường Scheduled Date phải là chuỗi ký tự.',
        ];
    }
}
