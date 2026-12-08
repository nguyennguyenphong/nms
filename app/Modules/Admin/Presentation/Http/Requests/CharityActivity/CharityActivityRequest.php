<?php

namespace App\Modules\Admin\Presentation\Http\Requests\CharityActivity;

use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use App\Modules\Admin\Domain\Enums\NotificationMethod;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Support\HtmlContentSanitizer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Validates charity activity store and update input.
 */
class CharityActivityRequest extends BaseFormRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        if ($this->has('content') && is_string($this->input('content'))) {
            $this->merge([
                'content' => app(HtmlContentSanitizer::class)->sanitize($this->input('content'), 'full'),
            ]);
        }

        $this->normalizeBooleanInputs(['remove_thumbnail', 'remove_banner']);
        if ($this->has('content_setting')) {
            $setting = $this->input('content_setting');
            if (is_array($setting)) {
                foreach ([
                    'is_public',
                    'is_featured',
                    'is_breaking',
                    'is_repeated',
                    'allow_comment',
                    'allow_share',
                    'allow_download',
                    'allow_print',
                ] as $field) {
                    $setting[$field] = $this->normalizeBooleanInput($setting[$field] ?? false);
                }

                if (isset($setting['meta_keywords']) && is_array($setting['meta_keywords'])) {
                    $keywords = array_filter(array_map(
                        static fn (mixed $item): string => trim((string) $item),
                        $setting['meta_keywords'],
                    ));
                    $setting['meta_keywords'] = implode(', ', $keywords);
                }

                $this->merge(['content_setting' => $setting]);
            }
        }
    }

    protected function failedValidation(Validator $validator): never
    {
        $fallback = $this->isUpdateRequest()
            ? trans('admin.invalidUpdateData')
            : trans('admin.invalidData');

        $message = $validator->errors()->first() ?: $fallback;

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

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    private function storeRules(): array
    {
        return [
            'fund_id' => 'nullable|integer|exists:donation_funds,id',
            'type' => ['required', Rule::enum(CharityActivityType::class)],
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:charity_activities,slug',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_amount' => 'nullable|numeric|min:0',
            'address' => 'nullable|string|max:255',
            'status' => ['required', Rule::enum(CharityActivityStatus::class)],
            'tags' => 'required|array|min:1',
            'tags.*' => 'required',
            'thumbnail' => $this->mediaRule('thumbnail'),
            'banner' => $this->mediaRule('banner'),
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:0',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.allow_print' => 'nullable|boolean',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_slug' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
            'content_setting.canonical_url' => 'nullable|string|max:255',
        ];
    }

    private function updateRules(): array
    {
        $id = $this->route('id');

        return [
            'version' => 'required|integer|min:1',
            'fund_id' => 'nullable|integer|exists:donation_funds,id',
            'type' => ['required', Rule::enum(CharityActivityType::class)],
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('charity_activities', 'slug')->ignore($id, 'id'),
            ],
            'description' => 'nullable|string',
            'content' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_amount' => 'nullable|numeric|min:0',
            'address' => 'nullable|string|max:255',
            'status' => ['required', Rule::enum(CharityActivityStatus::class)],
            'tags' => 'required|array|min:1',
            'tags.*' => 'required',
            'thumbnail' => $this->mediaRule('thumbnail'),
            'banner' => $this->mediaRule('banner'),
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:0',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.allow_print' => 'nullable|boolean',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_slug' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
            'content_setting.canonical_url' => 'nullable|string|max:255',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'fund_id.integer' => 'Quỹ cúng dường phải là một số nguyên hợp lệ.',
            'fund_id.exists' => 'Quỹ cúng dường không tồn tại.',
            'type.required' => 'Chủ đề cho hoạt động không được để trống.',
            'title.required' => 'Tiêu đề không được để trống.',
            'title.string' => 'Tiêu đề phải là chuỗi ký tự.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'slug.unique' => 'Đường dẫn tĩnh đã được sử dụng.',
            'content.required' => 'Nội dung chi tiết không được để trống.',
            'start_date.date' => 'Ngày bắt đầu không đúng định dạng ngày.',
            'end_date.date' => 'Ngày kết thúc không đúng định dạng ngày.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
            'target_amount.numeric' => 'Số tiền kêu gọi phải là số.',
            'target_amount.min' => 'Số tiền kêu gọi phải lớn hơn hoặc bằng 0.',
            'status.required' => 'Trạng thái hoạt động không được để trống.',
            'status.in' => 'Trạng thái hoạt động không hợp lệ.',
            'tags.required' => 'Vui lòng chọn hoặc nhập ít nhất một thẻ từ khóa (tag).',
            'tags.min' => 'Vui lòng chọn hoặc nhập ít nhất một thẻ từ khóa (tag).',
            'tags.*.required' => 'Thẻ từ khóa không được để trống.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'version.required' => 'Thiếu thông tin phiên bản dữ liệu (version).',
            'version.integer' => 'Phiên bản dữ liệu không hợp lệ.',
            'fund_id.integer' => 'Quỹ cúng dường phải là một số nguyên hợp lệ.',
            'fund_id.exists' => 'Quỹ cúng dường không tồn tại.',
            'type.required' => 'Chủ đề cho hoạt động không được để trống.',
            'title.required' => 'Tiêu đề không được để trống.',
            'title.string' => 'Tiêu đề phải là chuỗi ký tự.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'slug.unique' => 'Đường dẫn tĩnh đã được sử dụng.',
            'content.required' => 'Nội dung chi tiết không được để trống.',
            'start_date.date' => 'Ngày bắt đầu không đúng định dạng ngày.',
            'end_date.date' => 'Ngày kết thúc không đúng định dạng ngày.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
            'target_amount.numeric' => 'Số tiền kêu gọi phải là số.',
            'target_amount.min' => 'Số tiền kêu gọi phải lớn hơn hoặc bằng 0.',
            'status.required' => 'Trạng thái hoạt động không được để trống.',
            'status.in' => 'Trạng thái hoạt động không hợp lệ.',
            'tags.required' => 'Vui lòng chọn hoặc nhập ít nhất một thẻ từ khóa (tag).',
            'tags.min' => 'Vui lòng chọn hoặc nhập ít nhất một thẻ từ khóa (tag).',
            'tags.*.required' => 'Thẻ từ khóa không được để trống.',
        ];
    }

    private function mediaRule(string $field): string
    {
        if (! $this->hasFile($field)) {
            return 'nullable';
        }

        return 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB;
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
