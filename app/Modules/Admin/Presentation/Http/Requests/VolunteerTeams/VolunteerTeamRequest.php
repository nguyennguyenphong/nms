<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerTeams;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
        ];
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
        ];
    }
}
