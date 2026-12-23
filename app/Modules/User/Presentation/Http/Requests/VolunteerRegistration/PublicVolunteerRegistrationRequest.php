<?php

declare(strict_types=1);

namespace App\Modules\User\Presentation\Http\Requests\VolunteerRegistration;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations\TempleRefugeRegistrationRequest;
use Illuminate\Validation\Rule;

class PublicVolunteerRegistrationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'team_id' => (int) $this->input('team_id', 0),
            'full_name' => trim((string) $this->input('full_name', '')),
            'dharma_name' => $this->filled('dharma_name') ? trim((string) $this->input('dharma_name')) : null,
            'gender' => mb_strtolower(trim((string) $this->input('gender', 'male'))),
            'date_of_birth' => $this->filled('date_of_birth') ? (string) $this->input('date_of_birth') : null,
            'address' => $this->filled('address') ? trim((string) $this->input('address')) : null,
            'volunteer_skills' => $this->filled('volunteer_skills') ? trim((string) $this->input('volunteer_skills')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'team_id' => ['required', 'integer', Rule::exists('volunteer_teams', 'id')->whereNull('deleted_at')],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'dharma_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'string', Rule::in(TempleRefugeRegistrationRequest::VALID_GENDERS)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:1000'],
            'volunteer_skills' => ['nullable', 'string', 'max:1000'],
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
            'full_name.required' => trans('admin.validation.required'),
            'full_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'gender.required' => trans('admin.validation.required'),
            'gender.in' => trans('admin.validation.in'),
            'date_of_birth.date' => trans('admin.validation.date'),
            'date_of_birth.before' => trans('admin.templeRefugeRegistrations.dobBeforeToday'),
            'address.max' => trans('admin.validation.max1000', ['max' => 1000]),
            'volunteer_skills.max' => trans('admin.validation.max1000', ['max' => 1000]),
        ];
    }
}
