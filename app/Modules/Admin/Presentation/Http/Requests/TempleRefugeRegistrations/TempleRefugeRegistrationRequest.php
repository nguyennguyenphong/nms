<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleRefugeRegistrations;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

        $this->merge([
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($fullName),
            'buddhist_id' => $this->filled('buddhist_id') ? (int) $this->input('buddhist_id') : null,
            'full_name' => $fullName,
            'gender' => mb_strtolower(trim((string) $this->input('gender', 'male'))),
            'date_of_birth' => (string) $this->input('date_of_birth', ''),
            'phone' => trim((string) $this->input('phone', '')),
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
        return [
            'slug' => ['nullable', 'string', 'max:255'],
            'buddhist_id' => ['nullable', 'integer', Rule::exists('buddhists', 'id')->whereNull('deleted_at')],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'gender' => ['required', 'string', Rule::in(self::VALID_GENDERS)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'desired_dharma_name' => ['nullable', 'string', 'max:100'],
            'assigned_dharma_name' => ['nullable', 'string', 'max:100'],
            'refuge_master' => ['nullable', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:50'],
            'ceremony_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(self::VALID_STATUSES)],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
