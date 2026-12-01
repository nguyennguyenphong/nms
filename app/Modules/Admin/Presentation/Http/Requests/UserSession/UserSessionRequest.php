<?php

namespace App\Modules\Admin\Presentation\Http\Requests\UserSession;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class UserSessionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_token' => 'nullable|string',
            'user_id' => 'nullable|integer',
            'ip_address' => 'nullable|string',
            'user_agent' => 'nullable|string',
            'device' => 'nullable|string',
            'last_activity_at' => 'nullable|string',
            'expires_at' => 'nullable|string',
            'revoked_at' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'session_token.required' => 'Trường Session Token không được để trống.',
            'session_token.string' => 'Trường Session Token phải là chuỗi ký tự.',
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'ip_address.required' => 'Trường Ip Address không được để trống.',
            'ip_address.string' => 'Trường Ip Address phải là chuỗi ký tự.',
            'user_agent.required' => 'Trường User Agent không được để trống.',
            'user_agent.string' => 'Trường User Agent phải là chuỗi ký tự.',
            'device.required' => 'Trường Device không được để trống.',
            'device.string' => 'Trường Device phải là chuỗi ký tự.',
            'last_activity_at.required' => 'Trường Last Activity At không được để trống.',
            'last_activity_at.string' => 'Trường Last Activity At phải là chuỗi ký tự.',
            'expires_at.required' => 'Trường Expires At không được để trống.',
            'expires_at.string' => 'Trường Expires At phải là chuỗi ký tự.',
            'revoked_at.required' => 'Trường Revoked At không được để trống.',
            'revoked_at.string' => 'Trường Revoked At phải là chuỗi ký tự.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
