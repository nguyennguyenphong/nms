<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMembers;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class VolunteerTeamMemberRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'team_id' => (int) $this->input('team_id', 0),
            'buddhist_id' => (int) $this->input('buddhist_id', 0),
            'joined_at' => $this->filled('joined_at') ? (string) $this->input('joined_at') : now()->toDateString(),
            'left_at' => $this->filled('left_at') ? (string) $this->input('left_at') : null,
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $teamId = (int) $this->input('team_id', 0);

        return [
            'team_id' => ['required', 'integer', Rule::exists('volunteer_teams', 'id')->whereNull('deleted_at')],
            'buddhist_id' => [
                'required',
                'integer',
                Rule::exists('buddhists', 'id')->whereNull('deleted_at'),
                Rule::unique('volunteer_team_members', 'buddhist_id')
                    ->where(static fn ($q) => $q->where('team_id', $teamId))
                    ->ignore($id),
            ],
            'joined_at' => ['required', 'date'],
            'left_at' => ['nullable', 'date', 'after:joined_at'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'team_id.required' => trans('admin.volunteerTeamMembers.teamRequired'),
            'team_id.exists' => trans('admin.volunteerTeamMembers.teamNotFound'),
            'buddhist_id.required' => trans('admin.volunteerTeamMembers.buddhistRequired'),
            'buddhist_id.exists' => trans('admin.volunteerTeamMembers.buddhistNotFound'),
            'buddhist_id.unique' => trans('admin.volunteerTeamMembers.duplicateMember'),
            'joined_at.required' => trans('admin.volunteerTeamMembers.joinedAtRequired'),
            'left_at.after' => trans('admin.volunteerTeamMembers.leftAtAfterJoined'),
        ];
    }
}
