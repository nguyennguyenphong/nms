<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNotificationCampaign;

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationTemplate;
use App\Modules\Admin\Domain\Enums\NotificationCampaignStatus;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Domain\Enums\NotificationScheduleType;
use App\Modules\Admin\Domain\Enums\NotificationTargetType;
use App\Modules\Admin\Domain\Enums\SubscriptionFrequency;
use App\Modules\Admin\Domain\Enums\SubscriptionType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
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
            ->where('id', $this->route('id'))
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
            'version.required' => trans('admin.validation.required'),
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
                        $fail(trans('admin.templeNotificationCampaign.validation.segmentFilterRequired'));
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
                        $fail(trans('admin.templeNotificationCampaign.validation.recurrencePatternUnique'));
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
            'notification_category_id.required' => trans('admin.validation.required'),
            'notification_category_id.integer' => trans('admin.validation.integer'),
            'notification_category_id.exists' => trans('admin.validation.exists'),
            'template_id.required' => trans('admin.validation.required'),
            'template_id.integer' => trans('admin.validation.integer'),
            'template_id.exists' => trans('admin.validation.exists'),
            'title.required' => trans('admin.validation.required'),
            'title.string' => trans('admin.validation.string'),
            'title.min' => trans('admin.validation.min3', ['min' => 3]),
            'title.max' => trans('admin.validation.max500', ['max' => 500]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'description.required' => trans('admin.validation.required'),
            'description.string' => trans('admin.validation.string'),
            'channel.required' => trans('admin.validation.required'),
            'channel.in' => trans('admin.validation.in'),
            'target_type.required' => trans('admin.validation.required'),
            'target_type.in' => trans('admin.validation.in'),
            'segment_filter.required_if' => trans('admin.templeNotificationCampaign.validation.segmentFilterRequired'),
            'segment_filter.array' => trans('admin.validation.in'),
            'segment_filter.min' => trans('admin.templeNotificationCampaign.validation.segmentFilterRequired'),
            'segment_filter.subscription_type.in' => trans('admin.validation.in'),
            'segment_filter.frequency.in' => trans('admin.validation.in'),
            'segment_filter.buddhist_only.boolean' => trans('admin.validation.boolean'),
            'schedule_type.required' => trans('admin.validation.required'),
            'schedule_type.in' => trans('admin.validation.in'),
            'scheduled_at.required_if' => trans('admin.validation.required'),
            'scheduled_at.date' => trans('admin.validation.date'),
            'scheduled_at.after_or_equal' => trans('admin.templeNotificationCampaign.validation.scheduledAtMin3Hours'),
            'recurrence_pattern.required_if' => trans('admin.validation.required'),
            'recurrence_pattern.string' => trans('admin.validation.string'),
            'recurrence_pattern.max' => trans('admin.validation.max255', ['max' => 100]),
            'recurrence_pattern.regex' => trans('admin.templeNotificationCampaign.validation.recurrencePatternFormat'),
            'status.required' => trans('admin.validation.required'),
            'status.in' => trans('admin.validation.in'),
        ];
    }

    protected function failedValidation(Validator $validator): never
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
