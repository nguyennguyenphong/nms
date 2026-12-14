<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\UserSession;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class UserSessionRequest extends BaseFormRequest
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
            'id' => 'nullable|string|max:255',
            'session_token' => 'nullable|string|max:255',
            'user_id' => 'nullable|integer',
            'ip_address' => 'nullable|string',
            'user_agent' => 'nullable|string',
            'payload' => 'nullable|string',
            'last_activity' => 'nullable|integer',
            'device' => 'nullable|string',
            'last_activity_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'revoked_at' => 'nullable|date',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'session_token.required' => 'Trường Session Token không được để trống.',
            'session_token.string' => 'Trường Session Token phải là chuỗi ký tự.',
            'id.string' => 'Trường ID phải là chuỗi ký tự.',
            'id.max' => 'Trường ID không được vượt quá 255 ký tự.',
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'ip_address.required' => 'Trường Ip Address không được để trống.',
            'ip_address.string' => 'Trường Ip Address phải là chuỗi ký tự.',
            'user_agent.required' => 'Trường User Agent không được để trống.',
            'user_agent.string' => 'Trường User Agent phải là chuỗi ký tự.',
            'payload.string' => 'Trường Payload phải là chuỗi ký tự.',
            'last_activity.integer' => 'Trường Last Activity phải là số nguyên.',
            'device.required' => 'Trường Device không được để trống.',
            'device.string' => 'Trường Device phải là chuỗi ký tự.',
            'last_activity_at.required' => 'Trường Last Activity At không được để trống.',
            'last_activity_at.date' => 'Trường Last Activity At không hợp lệ.',
            'expires_at.required' => 'Trường Expires At không được để trống.',
            'expires_at.date' => 'Trường Expires At không hợp lệ.',
            'revoked_at.required' => 'Trường Revoked At không được để trống.',
            'revoked_at.date' => 'Trường Revoked At không hợp lệ.',
        ];
    }
}
