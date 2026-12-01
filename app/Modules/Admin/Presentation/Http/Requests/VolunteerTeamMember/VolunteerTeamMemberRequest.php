<?php

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMember;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class VolunteerTeamMemberRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'team_id' => 'nullable|integer',
            'buddhist_id' => 'nullable|integer',
            'joined_at' => 'nullable|string',
            'left_at' => 'nullable|string',
            'is_active' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'team_id.required' => 'Trường Team Id không được để trống.',
            'team_id.integer' => 'Trường Team Id phải là số nguyên.',
            'buddhist_id.required' => 'Trường Buddhist Id không được để trống.',
            'buddhist_id.integer' => 'Trường Buddhist Id phải là số nguyên.',
            'joined_at.required' => 'Trường Joined At không được để trống.',
            'joined_at.string' => 'Trường Joined At phải là chuỗi ký tự.',
            'left_at.required' => 'Trường Left At không được để trống.',
            'left_at.string' => 'Trường Left At phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
