<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationLog;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleNotificationLogRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'campaign_id' => 'nullable|integer',
            'subscriber_id' => 'nullable|integer',
            'recipient_email' => 'nullable|string',
            'recipient_phone' => 'nullable|string',
            'channel' => 'nullable|string',
            'subject' => 'nullable|string',
            'content' => 'nullable|string',
            'status' => 'nullable|string',
            'error_message' => 'nullable|string',
            'provider' => 'nullable|string',
            'provider_message_id' => 'nullable|string',
            'sent_at' => 'nullable|string',
            'delivered_at' => 'nullable|string',
            'opened_at' => 'nullable|string',
            'clicked_at' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'campaign_id.required' => 'Trường Campaign Id không được để trống.',
            'campaign_id.integer' => 'Trường Campaign Id phải là số nguyên.',
            'subscriber_id.required' => 'Trường Subscriber Id không được để trống.',
            'subscriber_id.integer' => 'Trường Subscriber Id phải là số nguyên.',
            'recipient_email.required' => 'Trường Recipient Email không được để trống.',
            'recipient_email.string' => 'Trường Recipient Email phải là chuỗi ký tự.',
            'recipient_phone.required' => 'Trường Recipient Phone không được để trống.',
            'recipient_phone.string' => 'Trường Recipient Phone phải là chuỗi ký tự.',
            'channel.required' => 'Trường Channel không được để trống.',
            'channel.string' => 'Trường Channel phải là chuỗi ký tự.',
            'subject.required' => 'Trường Subject không được để trống.',
            'subject.string' => 'Trường Subject phải là chuỗi ký tự.',
            'content.required' => 'Trường Content không được để trống.',
            'content.string' => 'Trường Content phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'error_message.required' => 'Trường Error Message không được để trống.',
            'error_message.string' => 'Trường Error Message phải là chuỗi ký tự.',
            'provider.required' => 'Trường Provider không được để trống.',
            'provider.string' => 'Trường Provider phải là chuỗi ký tự.',
            'provider_message_id.required' => 'Trường Provider Message Id không được để trống.',
            'provider_message_id.string' => 'Trường Provider Message Id phải là chuỗi ký tự.',
            'sent_at.required' => 'Trường Sent At không được để trống.',
            'sent_at.string' => 'Trường Sent At phải là chuỗi ký tự.',
            'delivered_at.required' => 'Trường Delivered At không được để trống.',
            'delivered_at.string' => 'Trường Delivered At phải là chuỗi ký tự.',
            'opened_at.required' => 'Trường Opened At không được để trống.',
            'opened_at.string' => 'Trường Opened At phải là chuỗi ký tự.',
            'clicked_at.required' => 'Trường Clicked At không được để trống.',
            'clicked_at.string' => 'Trường Clicked At phải là chuỗi ký tự.',
        ];
    }
}
