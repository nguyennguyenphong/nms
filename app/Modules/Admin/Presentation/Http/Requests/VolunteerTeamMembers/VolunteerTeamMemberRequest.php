<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeamMembers;

use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $teamId = (int) $this->input('team_id', 0);
            if ($teamId <= 0 || ! $this->boolean('is_active') || $validator->errors()->has('team_id')) {
                return;
            }

            $team = VolunteerTeam::query()->whereKey($teamId)->first(['id', 'is_active', 'max_members']);
            if ($team === null || ! $team->is_active) {
                $validator->errors()->add('team_id', trans('admin.volunteerTeamMembers.teamInactive'));

                return;
            }

            if ($team->max_members !== null) {
                $currentId = $this->route('id');
                $activeCount = VolunteerTeamMember::query()
                    ->where('team_id', $teamId)
                    ->where('is_active', true)
                    ->when($currentId !== null, static fn ($q) => $q->where('id', '!=', (int) $currentId))
                    ->count();

                if ($activeCount >= (int) $team->max_members) {
                    $validator->errors()->add('team_id', trans('admin.volunteerTeamMembers.teamFull'));
                }
            }
        });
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
