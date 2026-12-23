<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignments;

use App\Models\VolunteerAssignment;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VolunteerAssignmentRequest extends BaseFormRequest
{
    public const VALID_STATUSES = ['assigned', 'in_progress', 'completed', 'cancelled'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $task = trim((string) $this->input('task_description', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug(Str::limit($task, 60, '')),
            'team_id' => (int) $this->input('team_id', 0),
            'event_id' => $this->filled('event_id') ? (int) $this->input('event_id') : null,
            'buddhist_id' => (int) $this->input('buddhist_id', 0),
            'task_description' => $task,
            'shift_start' => $this->filled('shift_start') ? trim((string) $this->input('shift_start')) : '',
            'shift_end' => $this->filled('shift_end') ? trim((string) $this->input('shift_end')) : '',
            'status' => mb_strtolower(trim((string) $this->input('status', 'assigned'))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('volunteer_assignments', 'slug')
                    ->whereNull('deleted_at')
                    ->ignore($id),
            ],
            'team_id' => ['required', 'integer', Rule::exists('volunteer_teams', 'id')->whereNull('deleted_at')],
            'event_id' => ['nullable', 'integer', Rule::exists('temple_events', 'id')->whereNull('deleted_at')],
            'buddhist_id' => ['required', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'task_description' => ['required', 'string', 'min:5', 'max:500'],
            'shift_start' => ['required', 'date'],
            'shift_end' => ['required', 'date', 'after:shift_start'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateActiveTeam($validator);
            $this->validateActiveTeamMembership($validator);
            $this->validateShiftOverlap($validator);
        });
    }

    private function validateActiveTeam(Validator $validator): void
    {
        $teamId = (int) $this->input('team_id', 0);
        if ($teamId <= 0 || $validator->errors()->has('team_id')) {
            return;
        }

        $isActive = VolunteerTeam::query()
            ->whereKey($teamId)
            ->where('is_active', true)
            ->exists();

        if (! $isActive) {
            $validator->errors()->add('team_id', trans('admin.volunteerAssignments.teamInactive'));
        }
    }

    private function validateActiveTeamMembership(Validator $validator): void
    {
        $teamId = (int) $this->input('team_id', 0);
        $buddhistId = (int) $this->input('buddhist_id', 0);
        if ($teamId <= 0 || $buddhistId <= 0 || $validator->errors()->hasAny(['team_id', 'buddhist_id'])) {
            return;
        }

        $isMember = VolunteerTeamMember::query()
            ->where('team_id', $teamId)
            ->where('buddhist_id', $buddhistId)
            ->where('is_active', true)
            ->whereNull('left_at')
            ->exists();

        if (! $isMember) {
            $validator->errors()->add('buddhist_id', trans('admin.volunteerAssignments.notActiveTeamMember'));
        }
    }

    private function validateShiftOverlap(Validator $validator): void
    {
        $status = (string) $this->input('status', 'assigned');
        $buddhistId = (int) $this->input('buddhist_id', 0);

        if ($status === 'cancelled' || $buddhistId <= 0 || $validator->errors()->hasAny(['buddhist_id', 'shift_start', 'shift_end'])) {
            return;
        }

        $shiftStart = (string) $this->input('shift_start');
        $shiftEnd = (string) $this->input('shift_end');
        $currentId = $this->route('id');

        $hasOverlap = VolunteerAssignment::query()
            ->where('buddhist_id', $buddhistId)
            ->where('status', '!=', 'cancelled')
            ->when($currentId !== null, static fn ($q) => $q->where('id', '!=', (int) $currentId))
            ->where('shift_start', '<', $shiftEnd)
            ->where('shift_end', '>', $shiftStart)
            ->exists();

        if ($hasOverlap) {
            $validator->errors()->add('shift_start', trans('admin.volunteerAssignments.overlappingShift'));
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.unique' => trans('admin.volunteerAssignments.slugUnique'),
            'team_id.required' => trans('admin.volunteerAssignments.teamRequired'),
            'team_id.exists' => trans('admin.volunteerAssignments.teamNotFound'),
            'event_id.exists' => trans('admin.volunteerAssignments.eventNotFound'),
            'buddhist_id.required' => trans('admin.volunteerAssignments.buddhistRequired'),
            'buddhist_id.exists' => trans('admin.volunteerAssignments.buddhistNotFound'),
            'task_description.required' => trans('admin.volunteerAssignments.taskRequired'),
            'task_description.min' => trans('admin.volunteerAssignments.taskMin'),
            'task_description.max' => trans('admin.volunteerAssignments.taskMax'),
            'shift_start.required' => trans('admin.volunteerAssignments.shiftStartRequired'),
            'shift_start.date' => trans('admin.volunteerAssignments.shiftStartInvalid'),
            'shift_end.required' => trans('admin.volunteerAssignments.shiftEndRequired'),
            'shift_end.date' => trans('admin.volunteerAssignments.shiftEndInvalid'),
            'shift_end.after' => trans('admin.volunteerAssignments.shiftEndAfterStart'),
            'status.required' => trans('admin.volunteerAssignments.statusRequired'),
            'status.in' => trans('admin.volunteerAssignments.statusInvalid'),
        ];
    }
}
