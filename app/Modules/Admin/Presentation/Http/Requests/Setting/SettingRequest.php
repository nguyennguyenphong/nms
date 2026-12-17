<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Setting;

use App\Models\Setting;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Closure;
use Illuminate\Validation\Rule;

class SettingRequest extends BaseFormRequest
{
    public const VALID_GROUPS = ['general', 'email', 'notification', 'appearance', 'security'];

    public const VALID_TYPES = ['text', 'textarea', 'integer', 'float', 'boolean', 'json', 'select', 'color'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_encrypted']);

        $rawValue = $this->input('value');
        $normalizedValue = null;
        if (is_bool($rawValue)) {
            $normalizedValue = $rawValue ? '1' : '0';
        } elseif ($rawValue !== null && $rawValue !== '') {
            $normalizedValue = (string) $rawValue;
        }

        $type = mb_strtolower(trim((string) $this->input('type', 'text')));

        $normalizedOptions = null;
        if ($type === 'select' && is_array($this->input('options'))) {
            $seen = [];
            $items = [];
            foreach ($this->input('options') as $option) {
                if (! is_array($option)) {
                    continue;
                }
                $optValue = trim((string) ($option['value'] ?? ''));
                $optLabel = trim((string) ($option['label'] ?? ''));
                if ($optValue === '' && $optLabel === '') {
                    continue;
                }
                if ($optLabel === '') {
                    $optLabel = $optValue;
                }
                if ($optValue !== '' && isset($seen[$optValue])) {
                    continue;
                }
                if ($optValue !== '') {
                    $seen[$optValue] = true;
                }
                $items[] = [
                    'value' => $optValue,
                    'label' => $optLabel,
                ];
            }
            $normalizedOptions = $items;
        }

        $this->merge([
            'key_name' => mb_strtolower(trim((string) $this->input('key_name', ''))),
            'group_name' => mb_strtolower(trim((string) $this->input('group_name', 'general'))),
            'type' => $type,
            'options' => $normalizedOptions,
            'value' => $normalizedValue,
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $type = (string) $this->input('type', 'text');
        $existing = $id !== null ? Setting::query()->whereKey($id)->first() : null;
        $keepExistingSecret = $existing !== null
            && (bool) $existing->is_encrypted
            && $this->boolean('is_encrypted')
            && filled($existing->getRawOriginal('value'));

        return [
            'key_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9_.-]+$/',
                Rule::unique('settings', 'key_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'group_name' => ['required', 'string', Rule::in(self::VALID_GROUPS)],
            'type' => ['required', 'string', Rule::in(self::VALID_TYPES)],
            'options' => [
                Rule::requiredIf(fn (): bool => $type === 'select'),
                'nullable',
                'array',
                ...($type === 'select' ? ['min:1'] : []),
            ],
            'options.*.value' => ['required', 'string', 'max:255'],
            'options.*.label' => ['required', 'string', 'max:255'],
            'value' => [
                $keepExistingSecret ? 'nullable' : 'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail) use ($type): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $str = (string) $value;
                    if ($type === 'integer' && filter_var($str, FILTER_VALIDATE_INT) === false) {
                        $fail(trans('admin.setting.validation.invalidInteger'));
                    } elseif ($type === 'float' && ! is_numeric($str)) {
                        $fail(trans('admin.setting.validation.invalidFloat'));
                    } elseif ($type === 'boolean' && ! in_array(strtolower($str), ['1', '0', 'true', 'false'], true)) {
                        $fail(trans('admin.setting.validation.invalidBoolean'));
                    } elseif ($type === 'json') {
                        json_decode($str, true);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            $fail(trans('admin.setting.validation.invalidJson'));
                        }
                    } elseif ($type === 'color' && ! preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $str)) {
                        $fail(trans('admin.setting.validation.invalidColor'));
                    } elseif ($type === 'select') {
                        $options = $this->input('options');
                        $allowed = is_array($options)
                            ? array_values(array_filter(array_map(
                                static fn (mixed $item): string => is_array($item) ? (string) ($item['value'] ?? '') : '',
                                $options
                            ), static fn (string $val): bool => $val !== ''))
                            : [];
                        if (! in_array($str, $allowed, true)) {
                            $fail(trans('admin.setting.validation.invalidSelectOption'));
                        }
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_encrypted' => [
                'required',
                'boolean',
                function (string $attribute, mixed $value, Closure $fail) use ($type): void {
                    if ($type === 'select' && filter_var($value, FILTER_VALIDATE_BOOLEAN)) {
                        $fail(trans('admin.setting.validation.selectCannotBeEncrypted'));
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key_name.required' => trans('admin.validation.required'),
            'key_name.string' => trans('admin.validation.string'),
            'key_name.min' => trans('admin.validation.min', ['min' => 2]),
            'key_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'key_name.regex' => trans('admin.setting.validation.keyFormat'),
            'key_name.unique' => trans('admin.validation.unique'),
            'group_name.required' => trans('admin.validation.required'),
            'group_name.in' => trans('admin.setting.validation.invalidGroup'),
            'type.required' => trans('admin.validation.required'),
            'type.in' => trans('admin.setting.validation.invalidType'),
            'options.required' => trans('admin.setting.validation.optionsRequired'),
            'options.min' => trans('admin.setting.validation.optionsRequired'),
            'options.*.value.required' => trans('admin.setting.validation.optionValueRequired'),
            'options.*.label.required' => trans('admin.setting.validation.optionLabelRequired'),
            'value.required' => trans('admin.validation.required'),
            'value.string' => trans('admin.validation.string'),
            'description.string' => trans('admin.validation.string'),
            'is_encrypted.required' => trans('admin.validation.required'),
            'is_encrypted.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
