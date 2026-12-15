<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\EmailSubscriber;

use App\Modules\Admin\Domain\Enums\EmailSubscriberStatus;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class EmailSubscriberRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $rawSubscriptionTypes = $this->input('subscription_type');
        $typeList = is_array($rawSubscriptionTypes)
            ? $rawSubscriptionTypes
            : explode(',', (string) ($rawSubscriptionTypes ?? ''));

        $normalizedTypes = array_values(array_unique(array_filter(array_map(
            static fn (mixed $value): string => trim((string) $value),
            $typeList
        ))));

        if ($normalizedTypes === [] || in_array(SubscriptionType::ALL->value, $normalizedTypes, true)) {
            $normalizedTypes = [SubscriptionType::ALL->value];
        }

        $this->merge([
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : '',
            'name' => $this->filled('name') ? trim((string) $this->input('name')) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'buddhist_id' => $this->filled('buddhist_id') ? (int) $this->input('buddhist_id') : null,
            'user_id' => $this->filled('user_id') ? (int) $this->input('user_id') : null,
            'subscription_type' => $normalizedTypes,
            'frequency' => $this->filled('frequency') ? trim((string) $this->input('frequency')) : SubscriptionFrequency::WEEKLY->value,
            'status' => $this->filled('status') ? trim((string) $this->input('status')) : EmailSubscriberStatus::ACTIVE->value,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('email_subscribers', 'email')->ignore($id),
            ],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'buddhist_id' => ['nullable', 'integer', 'exists:buddhists,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'subscription_type' => ['required', 'array', 'min:1'],
            'subscription_type.*' => ['required', Rule::enum(SubscriptionType::class)],
            'frequency' => ['required', Rule::enum(SubscriptionFrequency::class)],
            'status' => ['required', Rule::enum(EmailSubscriberStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => trans('admin.validation.required'),
            'email.string' => trans('admin.validation.string'),
            'email.email' => trans('admin.validation.email'),
            'email.max' => trans('admin.validation.max255', ['max' => 255]),
            'email.unique' => trans('admin.validation.unique'),
            'name.string' => trans('admin.validation.string'),
            'name.max' => trans('admin.validation.max255', ['max' => 255]),
            'phone.string' => trans('admin.validation.string'),
            'phone.max' => trans('admin.validation.max20', ['max' => 20]),
            'buddhist_id.integer' => trans('admin.validation.integer'),
            'buddhist_id.exists' => trans('admin.validation.exists'),
            'user_id.integer' => trans('admin.validation.integer'),
            'user_id.exists' => trans('admin.validation.exists'),
            'subscription_type.required' => trans('admin.validation.required'),
            'subscription_type.array' => trans('admin.validation.array'),
            'subscription_type.*.in' => trans('admin.validation.in'),
            'frequency.required' => trans('admin.validation.required'),
            'frequency.in' => trans('admin.validation.in'),
            'status.required' => trans('admin.validation.required'),
            'status.in' => trans('admin.validation.in'),
        ];
    }
}
