<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\User;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [
            'username' => $this->filled('username') ? trim((string) $this->input('username')) : '',
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : '',
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'locked_until' => $this->filled('locked_until') ? trim((string) $this->input('locked_until')) : null,
        ];

        foreach (['is_active', 'two_factor_enabled', 'remove_user_avatar', 'remove_image_qr'] as $booleanField) {
            if ($this->has($booleanField)) {
                $parsed = filter_var($this->input($booleanField), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                $merge[$booleanField] = $parsed ?? false;
            }
        }

        if (! $this->has('is_active')) {
            $merge['is_active'] = true;
        }

        if (! $this->has('two_factor_enabled')) {
            $merge['two_factor_enabled'] = false;
        }

        $this->merge($merge);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $isUpdate = $this->isUpdateRequest();

        return [
            'username' => [
                'required',
                'string',
                'min:6',
                'max:255',
                Rule::unique('users', 'username')->ignore($id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'password' => $isUpdate
                ? ['nullable', 'string', 'min:6', 'max:255']
                : ['required', 'string', 'min:6', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'is_active' => ['required', 'boolean'],
            'two_factor_enabled' => ['nullable', 'boolean'],
            'locked_until' => ['nullable', 'date', 'after:'.now()->endOfDay()->toDateTimeString()],
            'user_avatar' => $this->hasFile('user_avatar')
                ? ['file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048']
                : ['nullable', 'string'],
            'remove_user_avatar' => ['nullable', 'boolean'],
            'image_qr' => $this->hasFile('image_qr')
                ? ['file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048']
                : ['nullable', 'string'],
            'remove_image_qr' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => trans('admin.validation.required'),
            'username.string' => trans('admin.validation.string'),
            'username.min' => trans('admin.validation.min', ['min' => 6]),
            'username.max' => trans('admin.validation.max255', ['max' => 255]),
            'username.unique' => trans('admin.validation.unique'),
            'email.required' => trans('admin.validation.required'),
            'email.string' => trans('admin.validation.string'),
            'email.email' => trans('admin.validation.email'),
            'email.max' => trans('admin.validation.max255', ['max' => 255]),
            'email.unique' => trans('admin.validation.unique'),
            'password.required' => trans('admin.validation.required'),
            'password.string' => trans('admin.validation.string'),
            'password.min' => trans('admin.validation.min', ['min' => 6]),
            'password.max' => trans('admin.validation.max255', ['max' => 255]),
            'phone.string' => trans('admin.validation.string'),
            'phone.regex' => trans('admin.user.validation.phoneRegex'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'two_factor_enabled.boolean' => trans('admin.validation.boolean'),
            'locked_until.date' => trans('admin.validation.date'),
            'locked_until.after' => trans('admin.user.validation.lockedUntilAfterToday'),
            'user_avatar.image' => trans('admin.validation.image'),
            'user_avatar.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, png, jpg, webp']),
            'user_avatar.max' => trans('admin.validation.maxFileSize', ['max' => '2 MB']),
            'image_qr.image' => trans('admin.validation.image'),
            'image_qr.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, png, jpg, webp']),
            'image_qr.max' => trans('admin.validation.maxFileSize', ['max' => '2 MB']),
        ];
    }
}
