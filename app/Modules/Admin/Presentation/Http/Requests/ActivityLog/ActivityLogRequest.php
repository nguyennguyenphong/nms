<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\ActivityLog;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ActivityLogRequest extends BaseFormRequest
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
            'action' => 'nullable|string',
            'model_type' => 'nullable|string',
            'model_name' => 'nullable|string',
            'record_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'old_values' => 'nullable|array',
            'new_values' => 'nullable|array',
            'ip_address' => 'nullable|string',
            'user_agent' => 'nullable|string',
            'status' => 'nullable|string',
            'error_message' => 'nullable|string',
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
            'action.required' => 'Trường Action không được để trống.',
            'action.string' => 'Trường Action phải là chuỗi ký tự.',
            'model_type.required' => 'Trường Model Type không được để trống.',
            'model_type.string' => 'Trường Model Type phải là chuỗi ký tự.',
            'model_name.required' => 'Trường Model Name không được để trống.',
            'model_name.string' => 'Trường Model Name phải là chuỗi ký tự.',
            'record_id.required' => 'Trường Record Id không được để trống.',
            'record_id.integer' => 'Trường Record Id phải là số nguyên.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'old_values.required' => 'Trường Old Values không được để trống.',
            'old_values.string' => 'Trường Old Values phải là chuỗi ký tự.',
            'new_values.required' => 'Trường New Values không được để trống.',
            'new_values.string' => 'Trường New Values phải là chuỗi ký tự.',
            'ip_address.required' => 'Trường Ip Address không được để trống.',
            'ip_address.string' => 'Trường Ip Address phải là chuỗi ký tự.',
            'user_agent.required' => 'Trường User Agent không được để trống.',
            'user_agent.string' => 'Trường User Agent phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'error_message.required' => 'Trường Error Message không được để trống.',
            'error_message.string' => 'Trường Error Message phải là chuỗi ký tự.',
        ];
    }
}
