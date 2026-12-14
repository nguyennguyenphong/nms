<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TempleNotificationTemplateRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);

        $variables = $this->input('variables');
        if (is_string($variables)) {
            $variables = preg_split('/[\r\n,]+/', $variables) ?: [];
            $variables = array_values(array_filter(array_map('trim', $variables), fn ($value) => $value !== ''));
            $this->merge(['variables' => $variables]);
        }

        $channel = $this->input('channel');
        $cleared = [];
        if ($channel === 'email') {
            $cleared = ['sms_content' => null, 'push_content' => null, 'in_app_content' => null];
        } elseif ($channel === 'sms') {
            $cleared = ['subject' => null, 'email_content' => null, 'push_content' => null, 'in_app_content' => null];
        } elseif ($channel === 'push') {
            $cleared = ['subject' => null, 'email_content' => null, 'sms_content' => null, 'in_app_content' => null];
        } elseif ($channel === 'in_app') {
            $cleared = ['subject' => null, 'email_content' => null, 'sms_content' => null, 'push_content' => null];
        }
        if ($cleared !== []) {
            $this->merge($cleared);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $templateId = null;
        if ($id) {
            $templateId = TempleNotificationTemplate::where('id', $id)->value('id');
        }

        $channelRule = Rule::unique('temple_notification_templates', 'channel')
            ->whereNull('deleted_at');

        if ($templateId) {
            $channelRule->ignore($templateId);
        }

        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'channel' => [
                'required',
                Rule::enum(NotificationChannel::class)->except([NotificationChannel::ALL]),
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (in_array($value, [NotificationChannel::SMS->value, NotificationChannel::IN_APP->value], true)) {
                        $fail(trans('admin.templeNotificationTemplate.featureInDevelopment'));
                    }
                },
                $channelRule,
            ],
            'subject' => ['nullable', 'required_if:channel,email', 'string', 'max:500'],
            'email_content' => ['nullable', 'required_if:channel,email', 'string'],
            'sms_content' => ['nullable', 'string'],
            'push_content' => ['nullable', 'required_if:channel,push', 'string'],
            'in_app_content' => ['nullable', 'string'],
            'variables' => ['nullable', 'array', 'max:50'],
            'variables.*' => ['required', 'string', 'distinct', 'max:100', 'regex:/^[A-Za-z][A-Za-z0-9_]*$/'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * Ensure every content placeholder is declared as a required payload variable.
     *
     * @return array<int, \Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $declared = $this->input('variables', []);
                $declared = is_array($declared) ? $declared : [];
                $required = [];

                $channel = $this->input('channel');
                $fieldsToCheck = match ($channel) {
                    'email' => ['subject', 'email_content'],
                    'sms' => ['sms_content'],
                    'push' => ['push_content'],
                    'in_app' => ['in_app_content'],
                    'website' => ['website_content'],
                    default => ['email_content', 'sms_content', 'push_content', 'in_app_content', 'website_content'],
                };

                foreach ($fieldsToCheck as $field) {
                    preg_match_all('/\{\{\s*([A-Za-z][A-Za-z0-9_]*)\s*\}\}/', (string) $this->input($field, ''), $matches);
                    $required = array_merge($required, $matches[1]);
                }

                $missing = array_diff(array_unique($required), $declared);
                if ($missing !== []) {
                    $validator->errors()->add(
                        'variables',
                        trans('admin.templeNotificationTemplate.validation.variablesMissing', [
                            'variables' => implode(', ', $missing),
                        ])
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => trans('admin.validation.required'),
            'name.string' => trans('admin.validation.string'),
            'name.min' => trans('admin.validation.min3', ['min' => 3]),
            'name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'description.string' => trans('admin.validation.string'),
            'channel.required' => trans('admin.validation.required'),
            'channel.in' => trans('admin.validation.in'),
            'channel.unique' => trans('admin.templeNotificationTemplate.validation.channelUnique'),
            'subject.required_if' => trans('admin.validation.required'),
            'subject.string' => trans('admin.validation.string'),
            'subject.max' => trans('admin.validation.max500', ['max' => 500]),
            'email_content.required_if' => trans('admin.validation.required'),
            'email_content.string' => trans('admin.validation.string'),
            'sms_content.required_if' => trans('admin.validation.required'),
            'sms_content.string' => trans('admin.validation.string'),
            'push_content.required_if' => trans('admin.validation.required'),
            'push_content.string' => trans('admin.validation.string'),
            'in_app_content.required_if' => trans('admin.validation.required'),
            'in_app_content.string' => trans('admin.validation.string'),
            'variables.max' => trans('admin.templeNotificationTemplate.validation.variablesMax'),
            'variables.*.distinct' => trans('admin.templeNotificationTemplate.validation.variableDistinct'),
            'variables.*.regex' => trans('admin.templeNotificationTemplate.validation.variableRegex'),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }

    protected function failedValidation(ValidatorContract $validator): never
    {
        $message = $validator->errors()->first() ?: trans('admin.messages.error');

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
}
