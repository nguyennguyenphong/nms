<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\DonationFund;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Validates donation fund store and update input.
 */
class DonationFundRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        $this->normalizeBooleanInputs(['is_active']);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isUpdate = $this->isUpdateRequest();
        $id = $this->route('id');

        $slugRule = Rule::unique('donation_funds', 'slug')->whereNull('deleted_at');
        if ($isUpdate) {
            $slugRule->ignore($id);
        }

        $rules = [
            'fund_name' => 'required|string|min:5|max:255',
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'description' => 'nullable|string|max:2000',
            'goal_amount' => 'nullable|numeric|min:0',
            'raised_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'required|boolean',
            'display_order' => 'nullable|integer|min:1|max:9998',
        ];

        if ($isUpdate) {
            $rules['version'] = 'nullable|integer';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fund_name.required' => trans('admin.validation.required'),
            'fund_name.string' => trans('admin.validation.string'),
            'fund_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'fund_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min1', ['min' => 1]),
            'display_order.max' => trans('admin.validation.max9998', ['max' => 9998]),
            'description.string' => trans('admin.validation.string'),
            'description.max' => trans('admin.validation.max2000', ['max' => 2000]),
            'goal_amount.numeric' => trans('admin.validation.numeric'),
            'goal_amount.min' => trans('admin.validation.min0', ['min' => 0]),
            'raised_amount.numeric' => trans('admin.validation.numeric'),
            'raised_amount.min' => trans('admin.validation.min0', ['min' => 0]),
            'end_date.after_or_equal' => trans('admin.validation.afterOrEqual'),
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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
