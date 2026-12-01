<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCampaign;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationTemplate;
use App\Modules\Admin\Domain\Enums\NotificationCampaignStatus;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Domain\Enums\NotificationScheduleType;
use App\Modules\Admin\Domain\Enums\NotificationTargetType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Support\HtmlContentSanitizer;
use Illuminate\Validation\Rule;

/**
 * Validates temple notification campaign store and update input.
 */
class TempleNotificationCampaignRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $description = $this->input('description');
        if (is_string($description)) {
            $this->merge([
                'description' => app(HtmlContentSanitizer::class)->sanitize($description, 'full'),
            ]);
        }

        $templateId = $this->input('template_id');
        $channel = is_numeric($templateId)
            ? TempleNotificationTemplate::query()->whereKey((int) $templateId)->value('channel')
            : null;
        $this->merge(['channel' => $channel]);

        $scheduleType = $this->input('schedule_type');
        $normalized = [];

        if ($scheduleType === 'scheduled') {
            $normalized['recurrence_pattern'] = null;
        } elseif ($scheduleType === 'recurring') {
            $normalized['scheduled_at'] = null;
        } elseif ($scheduleType === 'immediate') {
            $normalized['scheduled_at'] = null;
            $normalized['recurrence_pattern'] = null;
        }

        if ($this->input('target_type') !== 'segment') {
            $normalized['segment_filter'] = null;
        } elseif (is_array($this->input('segment_filter'))) {
            $normalized['segment_filter'] = array_filter(
                $this->input('segment_filter'),
                fn (mixed $filter) => $filter !== null && $filter !== ''
            );
        }

        $recurrencePattern = $this->input('recurrence_pattern');
        if ($scheduleType === 'recurring' && is_string($recurrencePattern)) {
            $normalized['recurrence_pattern'] = preg_replace(
                '/\s*,\s*/',
                ',',
                trim($recurrencePattern)
            );
        }

        $this->merge($normalized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    private function storeRules(): array
    {
        return $this->campaignRules([
            'required',
            'integer',
            Rule::exists('temple_notification_templates', 'id')
                ->where('is_active', true)
                ->whereNull('deleted_at'),
        ]);
    }

    private function updateRules(): array
    {
        $currentTemplateId = TempleNotificationCampaign::query()
            ->where('code', $this->route('code'))
            ->value('template_id');

        return [
            ...$this->campaignRules([
                'required',
                'integer',
                Rule::exists('temple_notification_templates', 'id')
                    ->where(function ($query) use ($currentTemplateId) {
                        $query->where('is_active', true);
                        if ($currentTemplateId !== null) {
                            $query->orWhere('id', $currentTemplateId);
                        }
                    })
                    ->whereNull('deleted_at'),
            ]),
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeMessages(): array
    {
        return $this->campaignMessages();
    }

    private function updateMessages(): array
    {
        return [
            ...$this->campaignMessages(),
            'version.required' => 'Phiên bản không được để trống.',
        ];
    }

    /**
     * @param  array<int, mixed>  $templateRules
     * @return array<string, mixed>
     */
    private function campaignRules(array $templateRules): array
    {
        return [
            'notification_category_id' => 'required|integer|exists:temple_notification_categories,id',
            'title' => 'required|string|min:3|max:500',
            'slug' => 'nullable|string|max:255',
            'description' => ['required', 'string', new CampaignDescriptionRule],
            'template_id' => $templateRules,
            'channel' => ['required', Rule::enum(NotificationChannel::class)],
            'target_type' => ['required', Rule::enum(NotificationTargetType::class)],
            'segment_filter' => [
                'nullable',
                'array:subscription_type,frequency,buddhist_only',
                'required_if:target_type,segment',
                'min:1',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (
                        $this->input('target_type') === 'segment'
                        && is_array($value)
                        && ! collect($value)->contains(fn (mixed $filter) => $filter !== null && $filter !== '')
                    ) {
                        $fail('Vui lòng cấu hình ít nhất một tiêu chí phân đoạn.');
                    }
                },
            ],
            'segment_filter.subscription_type' => ['nullable', Rule::enum(SubscriptionType::class)],
            'segment_filter.frequency' => ['nullable', Rule::enum(SubscriptionFrequency::class)],
            'segment_filter.buddhist_only' => ['nullable', 'boolean'],
            'schedule_type' => ['required', Rule::enum(NotificationScheduleType::class)],
            'scheduled_at' => [
                'nullable',
                'required_if:schedule_type,scheduled',
                'date',
                'after_or_equal:'.now()->addHours(3)->toDateTimeString(),
            ],
            'recurrence_pattern' => [
                'nullable',
                'required_if:schedule_type,recurring',
                'string',
                'max:100',
                'regex:/^(?:[1-9]|[12][0-9]|3[01])(?:,(?:[1-9]|[12][0-9]|3[01]))*$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && count(explode(',', $value)) !== count(array_unique(explode(',', $value)))) {
                        $fail('Mỗi ngày trong lịch định kỳ chỉ được khai báo một lần.');
                    }
                },
            ],
            'status' => ['required', Rule::enum(NotificationCampaignStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function campaignMessages(): array
    {
        return [
            'notification_category_id.required' => 'Vui lòng chọn danh mục thông báo.',
            'notification_category_id.exists' => 'Danh mục thông báo không tồn tại.',
            'template_id.required' => 'Vui lòng chọn mẫu thông báo.',
            'template_id.exists' => 'Mẫu thông báo không tồn tại.',
            'title.required' => 'Vui lòng nhập tiêu đề chiến dịch.',
            'title.min' => 'Tiêu đề chiến dịch phải có ít nhất 3 ký tự.',
            'title.max' => 'Tiêu đề chiến dịch không được quá 500 ký tự.',
            'description.required' => 'Vui lòng nhập nội dung mô tả chiến dịch.',
            'channel.required' => 'Vui lòng chọn kênh gửi thông báo.',
            'channel.in' => 'Kênh gửi thông báo không hợp lệ.',
            'target_type.required' => 'Vui lòng chọn đối tượng nhận thông báo.',
            'target_type.in' => 'Đối tượng nhận thông báo không hợp lệ.',
            'segment_filter.required_if' => 'Vui lòng cấu hình ít nhất một tiêu chí phân đoạn.',
            'segment_filter.array' => 'Bộ lọc đối tượng không hợp lệ.',
            'segment_filter.min' => 'Vui lòng chọn ít nhất một tiêu chí phân đoạn.',
            'segment_filter.subscription_type.in' => 'Loại nhận tin trong bộ lọc không hợp lệ.',
            'segment_filter.frequency.in' => 'Tần suất trong bộ lọc không hợp lệ.',
            'segment_filter.buddhist_only.boolean' => 'Tiêu chí Phật tử không hợp lệ.',
            'schedule_type.required' => 'Vui lòng chọn loại lịch gửi.',
            'schedule_type.in' => 'Loại lịch gửi không hợp lệ.',
            'scheduled_at.required_if' => 'Vui lòng chọn thời gian gửi theo lịch.',
            'scheduled_at.after_or_equal' => 'Thời gian gửi phải cách thời điểm hiện tại tối thiểu 3 giờ.',
            'recurrence_pattern.required_if' => 'Vui lòng cấu hình ngày gửi định kỳ.',
            'recurrence_pattern.regex' => 'Ngày gửi định kỳ phải là các ngày từ 1 đến 31, cách nhau bằng dấu phẩy.',
            'status.required' => 'Vui lòng chọn trạng thái chiến dịch.',
            'status.in' => 'Trạng thái chiến dịch không hợp lệ.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
