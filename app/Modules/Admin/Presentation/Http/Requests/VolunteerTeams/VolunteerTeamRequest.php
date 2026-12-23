<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeams;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VolunteerTeamRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $teamName = trim((string) $this->input('team_name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'team_name' => $teamName,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($teamName),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'leader_id' => $this->filled('leader_id') ? (int) $this->input('leader_id') : null,
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : true,
            'is_registration_open' => $this->has('is_registration_open') ? $this->boolean('is_registration_open') : false,
            'registration_opens_at' => $this->filled('registration_opens_at') ? trim((string) $this->input('registration_opens_at')) : null,
            'registration_closes_at' => $this->filled('registration_closes_at') ? trim((string) $this->input('registration_closes_at')) : null,
            'max_members' => $this->filled('max_members') ? (int) $this->input('max_members') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'team_name' => ['required', 'string', 'min:5', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'min:5',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('volunteer_teams', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'leader_id' => ['nullable', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'is_active' => ['required', 'boolean'],
            'is_registration_open' => ['required', 'boolean'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date', 'after_or_equal:registration_opens_at'],
            'max_members' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->boolean('is_active') && $this->boolean('is_registration_open')) {
                $validator->errors()->add('is_registration_open', trans('admin.volunteerTeams.cannotOpenWhenInactive'));
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'team_name.required' => trans('admin.volunteerTeams.teamNameRequired'),
            'team_name.min' => trans('admin.volunteerTeams.teamNameMin'),
            'slug.regex' => trans('admin.volunteerTeams.slugFormat'),
            'slug.unique' => trans('admin.volunteerTeams.slugUnique'),
            'leader_id.exists' => trans('admin.volunteerTeams.leaderNotFound'),
            'registration_closes_at.after_or_equal' => trans('admin.volunteerTeams.registrationClosesAfterOpens'),
            'max_members.min' => trans('admin.volunteerTeams.maxMembersMin'),
        ];
    }
}
