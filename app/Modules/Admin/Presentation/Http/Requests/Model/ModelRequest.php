<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Model;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ModelRequest extends BaseFormRequest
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
            'model_name' => 'nullable|string',
            'table_name' => 'nullable|string',
            'display_name' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'model_name.required' => 'Trường Model Name không được để trống.',
            'model_name.string' => 'Trường Model Name phải là chuỗi ký tự.',
            'table_name.required' => 'Trường Table Name không được để trống.',
            'table_name.string' => 'Trường Table Name phải là chuỗi ký tự.',
            'display_name.required' => 'Trường Display Name không được để trống.',
            'display_name.string' => 'Trường Display Name phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
        ];
    }
}
