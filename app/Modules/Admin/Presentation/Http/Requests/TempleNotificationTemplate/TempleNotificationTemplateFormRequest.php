<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class TempleNotificationTemplateFormRequest extends BaseFormRequest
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
                $channelRule,
            ],
            'subject' => ['nullable', 'required_if:channel,email', 'string', 'max:500'],
            'email_content' => ['nullable', 'required_if:channel,email', 'string'],
            'sms_content' => ['nullable', 'required_if:channel,sms', 'string'],
            'push_content' => ['nullable', 'required_if:channel,push', 'string'],
            'in_app_content' => ['nullable', 'required_if:channel,in_app', 'string'],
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
                        'Khai báo đầy đủ các biến đang dùng trong nội dung: '.implode(', ', $missing).'.'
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
            'name.required' => 'Vui lòng nhập tên mẫu thông báo.',
            'name.min' => 'Tên mẫu thông báo phải có ít nhất 3 ký tự.',
            'name.max' => 'Tên mẫu không được vượt quá 255 ký tự.',
            'channel.required' => 'Vui lòng chọn kênh gửi.',
            'channel.in' => 'Kênh gửi không hợp lệ.',
            'channel.unique' => 'Kênh gửi này đã tồn tại mẫu thông báo. Mỗi kênh chỉ được phép tạo một mẫu nội dung.',
            'subject.required_if' => 'Vui lòng nhập tiêu đề email.',
            'email_content.required_if' => 'Vui lòng nhập nội dung email.',
            'sms_content.required_if' => 'Vui lòng nhập nội dung SMS.',
            'push_content.required_if' => 'Vui lòng nhập nội dung push.',
            'in_app_content.required_if' => 'Vui lòng nhập nội dung in-app.',
            'variables.max' => 'Mẫu không được có quá 50 biến.',
            'variables.*.distinct' => 'Tên biến không được trùng lặp.',
            'variables.*.regex' => 'Tên biến phải bắt đầu bằng chữ cái và chỉ gồm chữ, số hoặc dấu gạch dưới.',
            'is_active.required' => 'Vui lòng chọn trạng thái mẫu.',
            'is_active.boolean' => 'Trạng thái mẫu không hợp lệ.',
        ];
    }
}
