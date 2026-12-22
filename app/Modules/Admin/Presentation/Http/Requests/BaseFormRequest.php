<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Base form request providing boolean normalization, update-route detection,
 * and standard toast-formatted validation failure responses.
 */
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

    /**
     * @param  array<int, string>  $fields
     */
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

    protected function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }

    protected function failedValidation(Validator $validator)
    {
        $message = $validator->errors()->first() ?: trans('admin.messages.error');

        throw new HttpResponseException(
            back()
                ->withInput()
                ->withErrors($validator)
                ->with([
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }
}
