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

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => 'nullable|string|email',
            'name' => 'nullable|string',
            'phone' => 'nullable|string',
            'buddhist_id' => 'nullable|integer',
            'user_id' => 'nullable|integer',
            'subscription_type' => ['nullable', Rule::enum(SubscriptionType::class)],
            'frequency' => ['nullable', Rule::enum(SubscriptionFrequency::class)],
            'status' => ['nullable', Rule::enum(EmailSubscriberStatus::class)],
            'verification_token' => 'nullable|string',
            'verified_at' => 'nullable|string',
            'last_sent_at' => 'nullable|string',
            'subscribed_at' => 'nullable|string',
            'unsubscribed_at' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Trường Email không được để trống.',
            'email.string' => 'Trường Email phải là chuỗi ký tự.',
            'email.email' => 'Trường Email phải là địa chỉ email hợp lệ.',
            'name.required' => 'Trường Name không được để trống.',
            'name.string' => 'Trường Name phải là chuỗi ký tự.',
            'phone.required' => 'Trường Phone không được để trống.',
            'phone.string' => 'Trường Phone phải là chuỗi ký tự.',
            'buddhist_id.required' => 'Trường Buddhist Id không được để trống.',
            'buddhist_id.integer' => 'Trường Buddhist Id phải là số nguyên.',
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'subscription_type.required' => 'Trường Subscription Type không được để trống.',
            'subscription_type.string' => 'Trường Subscription Type phải là chuỗi ký tự.',
            'frequency.required' => 'Trường Frequency không được để trống.',
            'frequency.string' => 'Trường Frequency phải là chuỗi ký tự.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'verification_token.required' => 'Trường Verification Token không được để trống.',
            'verification_token.string' => 'Trường Verification Token phải là chuỗi ký tự.',
            'verified_at.required' => 'Trường Verified At không được để trống.',
            'verified_at.string' => 'Trường Verified At phải là chuỗi ký tự.',
            'last_sent_at.required' => 'Trường Last Sent At không được để trống.',
            'last_sent_at.string' => 'Trường Last Sent At phải là chuỗi ký tự.',
            'subscribed_at.required' => 'Trường Subscribed At không được để trống.',
            'subscribed_at.string' => 'Trường Subscribed At phải là chuỗi ký tự.',
            'unsubscribed_at.required' => 'Trường Unsubscribed At không được để trống.',
            'unsubscribed_at.string' => 'Trường Unsubscribed At phải là chuỗi ký tự.',
        ];
    }
}
