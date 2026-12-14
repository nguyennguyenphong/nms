<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeam;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class VolunteerTeamRequest extends BaseFormRequest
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
            'team_name' => 'nullable|string',
            'description' => 'nullable|string',
            'leader_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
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
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
        ];
    }
}
