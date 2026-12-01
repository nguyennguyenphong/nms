<?php

namespace App\Modules\Admin\Presentation\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseFormRequest extends FormRequest
{
    protected function normalizeBooleanInput(mixed $value): mixed
    {
        return match ($value) {
            true, 1, '1' => true,
            false, 0, '0' => false,
            default => $value,
        };
    }

    protected function normalizeBooleanInputs(array $fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            if ($this->exists($field)) {
                $normalized[$field] = $this->normalizeBooleanInput($this->input($field));
            }
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            back()->with('toast', [
                'type' => 'error',
                'message' => $validator->errors()->first(),
            ])->withErrors($validator)->withInput()
        );
    }
}
