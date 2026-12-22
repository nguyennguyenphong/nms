<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations;

use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TempleRefugeRegistrationRequest extends BaseFormRequest
{
    public const VALID_GENDERS = ['male', 'female', 'other'];

    public const VALID_STATUSES = ['pending', 'approved', 'completed', 'cancelled'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fullName = trim((string) $this->input('full_name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $phone = preg_replace('/\s+/', '', trim((string) $this->input('phone', ''))) ?? '';

        $this->merge([
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null,
            'period_id' => $this->filled('period_id') ? (int) $this->input('period_id') : null,
            'buddhist_id' => $this->filled('buddhist_id') ? (int) $this->input('buddhist_id') : null,
            'full_name' => $fullName,
            'gender' => mb_strtolower(trim((string) $this->input('gender', 'male'))),
            'date_of_birth' => (string) $this->input('date_of_birth', ''),
            'phone' => $phone,
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : null,
            'address' => trim((string) $this->input('address', '')),
            'desired_dharma_name' => $this->filled('desired_dharma_name') ? trim((string) $this->input('desired_dharma_name')) : null,
            'assigned_dharma_name' => $this->filled('assigned_dharma_name') ? trim((string) $this->input('assigned_dharma_name')) : null,
            'refuge_master' => $this->filled('refuge_master') ? trim((string) $this->input('refuge_master')) : null,
            'certificate_number' => $this->filled('certificate_number') ? trim((string) $this->input('certificate_number')) : null,
            'ceremony_date' => (string) $this->input('ceremony_date', ''),
            'status' => mb_strtolower(trim((string) $this->input('status', 'pending'))),
            'note' => $this->filled('note') ? trim((string) $this->input('note')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $isCompleted = $this->input('status') === 'completed';

        return [
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_refuge_registrations', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'period_id' => ['nullable', 'integer', Rule::exists('temple_refuge_periods', 'id')->whereNull('deleted_at')],
            'buddhist_id' => ['nullable', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'gender' => ['required', 'string', Rule::in(self::VALID_GENDERS)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+().-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'desired_dharma_name' => ['nullable', 'string', 'max:100'],
            'assigned_dharma_name' => [$isCompleted ? 'required' : 'nullable', 'string', 'max:100'],
            'refuge_master' => [$isCompleted ? 'required' : 'nullable', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:50'],
            'ceremony_date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $phone = (string) $this->input('phone', '');
            $ceremonyDate = (string) $this->input('ceremony_date', '');
            $status = (string) $this->input('status', 'pending');

            if ($phone === '' || $ceremonyDate === '' || $status === 'cancelled') {
                return;
            }

            $id = $this->route('id');
            $duplicate = TempleRefugeRegistration::query()
                ->where('phone', $phone)
                ->whereDate('ceremony_date', $ceremonyDate)
                ->where('status', '!=', 'cancelled')
                ->when($id !== null, static fn ($q) => $q->where('id', '!=', (int) $id))
                ->exists();

            if ($duplicate) {
                $validator->errors()->add('phone', trans('admin.templeRefugeRegistrations.duplicateRegistration'));
            }

            $periodId = $this->input('period_id');
            if ($periodId !== null) {
                $period = TempleRefugePeriod::query()->whereKey((int) $periodId)->first();
                if ($period !== null && $period->max_participants !== null) {
                    $activeCount = TempleRefugeRegistration::query()
                        ->where('period_id', $period->id)
                        ->where('status', '!=', 'cancelled')
                        ->when($id !== null, static fn ($q) => $q->where('id', '!=', (int) $id))
                        ->count();

                    if ($activeCount >= (int) $period->max_participants) {
                        $validator->errors()->add('period_id', trans('admin.templeRefugeRegistrations.periodFull'));
                    }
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
            'slug.regex' => trans('admin.templeRefugeRegistrations.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
            'period_id.exists' => trans('admin.validation.exists'),
            'buddhist_id.exists' => trans('admin.validation.exists'),
            'full_name.required' => trans('admin.validation.required'),
            'full_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'full_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'gender.required' => trans('admin.validation.required'),
            'gender.in' => trans('admin.validation.in'),
            'date_of_birth.required' => trans('admin.validation.required'),
            'date_of_birth.date' => trans('admin.validation.date'),
            'date_of_birth.before' => trans('admin.templeRefugeRegistrations.dobBeforeToday'),
            'phone.required' => trans('admin.validation.required'),
            'phone.min' => trans('admin.validation.min8', ['min' => 8]),
            'phone.max' => trans('admin.validation.max20', ['max' => 20]),
            'phone.regex' => trans('admin.templeRefugeRegistrations.phoneFormat'),
            'email.email' => trans('admin.validation.email'),
            'address.required' => trans('admin.validation.required'),
            'address.max' => trans('admin.validation.max1000', ['max' => 1000]),
            'assigned_dharma_name.required' => trans('admin.validation.required'),
            'refuge_master.required' => trans('admin.validation.required'),
            'ceremony_date.required' => trans('admin.validation.required'),
            'ceremony_date.date' => trans('admin.validation.date'),
            'ceremony_date.after_or_equal' => trans('admin.templeRefugeRegistrations.ceremonyDateNotInPast'),
            'status.required' => trans('admin.validation.required'),
            'status.in' => trans('admin.validation.in'),
            'note.max' => trans('admin.validation.max2000', ['max' => 2000]),
        ];
    }
}
