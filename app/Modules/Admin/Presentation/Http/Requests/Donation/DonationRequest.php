<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Donation;

use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Form request for validating donation store and update input.
 */
class DonationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_anonymous', 'receipt_issued']);

        if ($this->isNonMonetaryMethod() && ($this->input('amount') === null || $this->input('amount') === '')) {
            $this->merge(['amount' => 0]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isNonMonetary = $this->isNonMonetaryMethod();
        $hasPositiveAmount = is_numeric($this->input('amount')) && (float) $this->input('amount') > 0;

        $rules = [
            'donor_name' => 'required|string|min:2|max:255',
            'amount' => $isNonMonetary ? 'nullable|numeric|min:0' : 'required|numeric|min:1000',
            'fund_id' => 'required|integer|exists:donation_funds,id',
            'buddhist_id' => 'nullable|integer|exists:buddhists,id',
            'donor_phone' => 'nullable|string|max:20',
            'donor_email' => 'nullable|email|max:255',
            'is_anonymous' => 'nullable|boolean',
            'currency' => 'nullable|string|max:10',
            'payment_method' => ['nullable', 'max:50', Rule::enum(DonationPaymentMethod::class)],
            'payment_reference' => [
                $isNonMonetary && ! $hasPositiveAmount ? 'required' : 'nullable',
                'string',
                'max:255',
            ],
            'dedication_note' => 'nullable|string|max:2000',
            'related_event_id' => 'nullable|integer|exists:temple_events,id',
            'charity_activity_id' => 'nullable|integer|exists:charity_activities,id',
            'status' => ['nullable', Rule::enum(DonationStatus::class)],
            'receipt_issued' => 'nullable|boolean',
            'receipt_url' => 'nullable|string|max:255',
        ];

        if ($this->isUpdateRequest()) {
            $rules['version'] = 'required|integer|min:1';
        }

        return $rules;
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'donor_name.required' => trans('admin.validation.required'),
            'donor_name.string' => trans('admin.validation.string'),
            'donor_name.min' => trans('admin.validation.min2', ['min' => 2]),
            'donor_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'amount.required' => trans('admin.validation.required'),
            'amount.numeric' => trans('admin.validation.numeric'),
            'amount.min' => $this->isNonMonetaryMethod()
                ? trans('admin.validation.min0', ['min' => 0])
                : trans('admin.validation.minAmount1000'),
            'fund_id.required' => trans('admin.validation.required'),
            'fund_id.integer' => trans('admin.validation.integer'),
            'fund_id.exists' => trans('admin.validation.exists'),
            'buddhist_id.integer' => trans('admin.validation.integer'),
            'buddhist_id.exists' => trans('admin.validation.exists'),
            'donor_email.email' => trans('admin.validation.email'),
            'donor_phone.max' => trans('admin.validation.max20', ['max' => 20]),
            'payment_reference.required' => trans('admin.validation.required'),
            'payment_reference.max' => trans('admin.validation.max255', ['max' => 255]),
            'related_event_id.exists' => trans('admin.validation.exists'),
            'charity_activity_id.exists' => trans('admin.validation.exists'),
            'version.required' => trans('admin.validation.required'),
            'version.integer' => trans('admin.validation.integer'),
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        $fallback = $this->isUpdateRequest()
            ? trans('admin.invalidUpdateData')
            : trans('admin.invalidData');

        $message = $validator->errors()->first() ?: $fallback;

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with([
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function isNonMonetaryMethod(): bool
    {
        $method = DonationPaymentMethod::tryFrom((string) $this->input('payment_method', 'cash'));

        return $method?->isNonMonetary() ?? false;
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
