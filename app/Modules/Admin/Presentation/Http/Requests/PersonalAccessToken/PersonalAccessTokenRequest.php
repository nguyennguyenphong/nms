<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PersonalAccessToken;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class PersonalAccessTokenRequest extends BaseFormRequest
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
            'tokenable_type' => 'nullable|string',
            'tokenable_id' => 'nullable|integer',
            'name' => 'nullable|string',
            'token_hash' => 'nullable|string',
            'abilities' => 'nullable|array',
            'last_used_at' => 'nullable|string',
            'expires_at' => 'nullable|string',
            'revoked_at' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tokenable_type.required' => 'Trường Tokenable Type không được để trống.',
            'tokenable_type.string' => 'Trường Tokenable Type phải là chuỗi ký tự.',
            'tokenable_id.required' => 'Trường Tokenable Id không được để trống.',
            'tokenable_id.integer' => 'Trường Tokenable Id phải là số nguyên.',
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'token_hash.required' => 'Trường Token Hash không được để trống.',
            'token_hash.string' => 'Trường Token Hash phải là chuỗi ký tự.',
            'abilities.required' => 'Trường Abilities không được để trống.',
            'abilities.string' => 'Trường Abilities phải là chuỗi ký tự.',
            'last_used_at.required' => 'Trường Last Used At không được để trống.',
            'last_used_at.string' => 'Trường Last Used At phải là chuỗi ký tự.',
            'expires_at.required' => 'Trường Expires At không được để trống.',
            'expires_at.string' => 'Trường Expires At phải là chuỗi ký tự.',
            'revoked_at.required' => 'Trường Revoked At không được để trống.',
            'revoked_at.string' => 'Trường Revoked At phải là chuỗi ký tự.',
        ];
    }
}
