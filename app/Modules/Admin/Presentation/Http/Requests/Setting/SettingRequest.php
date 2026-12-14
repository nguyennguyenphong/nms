<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Setting;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class SettingRequest extends BaseFormRequest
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
            'key_name' => 'nullable|string',
            'value' => 'nullable|string',
            'type' => 'nullable|string',
            'group_name' => 'nullable|string',
            'description' => 'nullable|string',
            'is_encrypted' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key_name.required' => 'Trường Key Name không được để trống.',
            'key_name.string' => 'Trường Key Name phải là chuỗi ký tự.',
            'value.required' => 'Trường Value không được để trống.',
            'value.string' => 'Trường Value phải là chuỗi ký tự.',
            'type.required' => 'Trường Type không được để trống.',
            'type.string' => 'Trường Type phải là chuỗi ký tự.',
            'group_name.required' => 'Trường Group Name không được để trống.',
            'group_name.string' => 'Trường Group Name phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'is_encrypted.required' => 'Trường Is Encrypted không được để trống.',
            'is_encrypted.integer' => 'Trường Is Encrypted phải là số nguyên.',
        ];
    }
}
