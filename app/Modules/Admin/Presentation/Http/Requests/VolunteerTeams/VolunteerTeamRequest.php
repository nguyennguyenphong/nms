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
        $this->normalizeBooleanInputs(['is_active']);
        $teamName = trim((string) $this->input('team_name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'team_name' => $teamName,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($teamName),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'leader_id' => $this->filled('leader_id') ? (int) $this->input('leader_id') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'team_name' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('volunteer_teams', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'leader_id' => ['nullable', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
