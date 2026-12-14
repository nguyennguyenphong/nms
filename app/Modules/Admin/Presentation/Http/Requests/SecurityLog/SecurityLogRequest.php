<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\SecurityLog;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class SecurityLogRequest extends BaseFormRequest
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
            'user_id' => 'nullable|integer',
            'event_type' => 'nullable|string',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'ip_address' => 'nullable|string',
            'user_agent' => 'nullable|string',
            'device' => 'nullable|string',
            'status' => 'nullable|string',
            'severity' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'event_type.required' => 'Trường Event Type không được để trống.',
            'event_type.string' => 'Trường Event Type phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'location.required' => 'Trường Location không được để trống.',
            'location.string' => 'Trường Location phải là chuỗi ký tự.',
            'ip_address.required' => 'Trường Ip Address không được để trống.',
            'ip_address.string' => 'Trường Ip Address phải là chuỗi ký tự.',
            'user_agent.required' => 'Trường User Agent không được để trống.',
            'user_agent.string' => 'Trường User Agent phải là chuỗi ký tự.',
            'device.required' => 'Trường Device không được để trống.',
            'device.string' => 'Trường Device phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'severity.required' => 'Trường Severity không được để trống.',
            'severity.string' => 'Trường Severity phải là chuỗi ký tự.',
        ];
    }
}
