<?php

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeam;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class VolunteerTeamRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'team_name' => 'nullable|string',
            'description' => 'nullable|string',
            'leader_id' => 'nullable|integer',
            'is_active' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'team_name.required' => 'Trường Team Name không được để trống.',
            'team_name.string' => 'Trường Team Name phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'leader_id.required' => 'Trường Leader Id không được để trống.',
            'leader_id.integer' => 'Trường Leader Id phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
