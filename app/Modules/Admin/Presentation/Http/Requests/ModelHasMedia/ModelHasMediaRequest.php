<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\ModelHasMedia;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ModelHasMediaRequest extends BaseFormRequest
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
            'media_id' => 'nullable|integer',
            'model_type' => 'nullable|string',
            'model_id' => 'nullable|integer',
            'collection_name' => 'nullable|string',
            'name' => 'nullable|string',
            'order_column' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'media_id.required' => 'Trường Media Id không được để trống.',
            'media_id.integer' => 'Trường Media Id phải là số nguyên.',
            'model_type.required' => 'Trường Model Type không được để trống.',
            'model_type.string' => 'Trường Model Type phải là chuỗi ký tự.',
            'model_id.required' => 'Trường Model Id không được để trống.',
            'model_id.integer' => 'Trường Model Id phải là số nguyên.',
            'collection_name.required' => 'Trường Collection Name không được để trống.',
            'collection_name.string' => 'Trường Collection Name phải là chuỗi ký tự.',
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'order_column.required' => 'Trường Order Column không được để trống.',
            'order_column.integer' => 'Trường Order Column phải là số nguyên.',
        ];
    }
}
