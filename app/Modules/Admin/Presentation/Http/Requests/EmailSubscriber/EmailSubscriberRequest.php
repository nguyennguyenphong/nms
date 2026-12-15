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
        $this->merge([
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : '',
            'name' => $this->filled('name') ? trim((string) $this->input('name')) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'buddhist_id' => $this->filled('buddhist_id') ? (int) $this->input('buddhist_id') : null,
            'user_id' => $this->filled('user_id') ? (int) $this->input('user_id') : null,
            'subscription_type' => $this->filled('subscription_type') ? trim((string) $this->input('subscription_type')) : SubscriptionType::ALL->value,
            'subscribed_types' => is_array($this->input('subscribed_types'))
                ? array_values(array_filter(array_map(static fn (mixed $v): string => trim((string) $v), $this->input('subscribed_types'))))
                : [],
            'frequency' => $this->filled('frequency') ? trim((string) $this->input('frequency')) : SubscriptionFrequency::WEEKLY->value,
            'status' => $this->filled('status') ? trim((string) $this->input('status')) : EmailSubscriberStatus::ACTIVE->value,
            'locale' => $this->filled('locale') ? trim((string) $this->input('locale')) : 'vi',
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
            'subscription_type' => ['required', Rule::enum(SubscriptionType::class)],
            'subscribed_types' => ['nullable', 'array'],
            'subscribed_types.*' => ['string', Rule::in(SubscriptionType::contentValues())],
            'frequency' => ['required', Rule::enum(SubscriptionFrequency::class)],
            'status' => ['required', Rule::enum(EmailSubscriberStatus::class)],
            'locale' => ['required', 'string', Rule::in(['vi', 'en', 'zh'])],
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
            'subscription_type.in' => trans('admin.validation.in'),
            'subscribed_types.array' => trans('admin.validation.array'),
            'subscribed_types.*.in' => trans('admin.validation.in'),
            'frequency.required' => trans('admin.validation.required'),
            'frequency.in' => trans('admin.validation.in'),
            'status.required' => trans('admin.validation.required'),
            'status.in' => trans('admin.validation.in'),
            'locale.required' => trans('admin.validation.required'),
            'locale.in' => trans('admin.validation.in'),
        ];
    }
}
