<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\VolunteerAssignments;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
            'shift_start' => (string) $this->input('shift_start', ''),
            'shift_end' => (string) $this->input('shift_end', ''),
            'status' => mb_strtolower(trim((string) $this->input('status', 'assigned'))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['nullable', 'string', 'max:255'],
            'team_id' => ['required', 'integer', Rule::exists('volunteer_teams', 'id')->whereNull('deleted_at')],
            'event_id' => ['nullable', 'integer', Rule::exists('temple_events', 'id')->whereNull('deleted_at')],
            'buddhist_id' => ['required', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'task_description' => ['required', 'string', 'min:3', 'max:255'],
            'shift_start' => ['required', 'date'],
            'shift_end' => ['required', 'date', 'after:shift_start'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
        ];
    }
}
