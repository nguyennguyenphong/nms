<?php

namespace App\Modules\Admin\Presentation\Http\Requests\ContentRevision;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ContentRevisionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'revisionable_type' => 'nullable|string',
            'revisionable_id' => 'nullable|integer',
            'version_number' => 'nullable|integer',
            'snapshot' => 'nullable|array',
            'change_summary' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'revisionable_type.required' => 'Trường Revisionable Type không được để trống.',
            'revisionable_type.string' => 'Trường Revisionable Type phải là chuỗi ký tự.',
            'revisionable_id.required' => 'Trường Revisionable Id không được để trống.',
            'revisionable_id.integer' => 'Trường Revisionable Id phải là số nguyên.',
            'version_number.required' => 'Trường Version Number không được để trống.',
            'version_number.integer' => 'Trường Version Number phải là số nguyên.',
            'snapshot.required' => 'Trường Snapshot không được để trống.',
            'snapshot.string' => 'Trường Snapshot phải là chuỗi ký tự.',
            'change_summary.required' => 'Trường Change Summary không được để trống.',
            'change_summary.string' => 'Trường Change Summary phải là chuỗi ký tự.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
