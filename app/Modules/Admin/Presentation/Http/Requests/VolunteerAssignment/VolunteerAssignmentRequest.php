<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignment;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class VolunteerAssignmentRequest extends BaseFormRequest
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
            'team_id' => 'nullable|integer',
            'event_id' => 'nullable|integer',
            'buddhist_id' => 'nullable|integer',
            'task_description' => 'nullable|string',
            'shift_start' => 'nullable|string',
            'shift_end' => 'nullable|string',
            'status' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'team_id.required' => 'Trường Team Id không được để trống.',
            'team_id.integer' => 'Trường Team Id phải là số nguyên.',
            'event_id.required' => 'Trường Event Id không được để trống.',
            'event_id.integer' => 'Trường Event Id phải là số nguyên.',
            'buddhist_id.required' => 'Trường Buddhist Id không được để trống.',
            'buddhist_id.integer' => 'Trường Buddhist Id phải là số nguyên.',
            'task_description.required' => 'Trường Task Description không được để trống.',
            'task_description.string' => 'Trường Task Description phải là chuỗi ký tự.',
            'shift_start.required' => 'Trường Shift Start không được để trống.',
            'shift_start.string' => 'Trường Shift Start phải là chuỗi ký tự.',
            'shift_end.required' => 'Trường Shift End không được để trống.',
            'shift_end.string' => 'Trường Shift End phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
        ];
    }
}
