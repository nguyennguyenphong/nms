<?php

namespace App\Modules\Admin\Presentation\Http\Requests\CharityActivity;

use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use App\Modules\Admin\Domain\Enums\NotificationMethod;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates charity activity store and update input.
 */
class CharityActivityRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('content_setting')) {
            $setting = $this->input('content_setting');
            if (is_array($setting)) {
                $setting['is_public'] = isset($setting['is_public']) ? (int) $setting['is_public'] : 0;
                $setting['is_featured'] = isset($setting['is_featured']) ? (int) $setting['is_featured'] : 0;
                $setting['is_breaking'] = isset($setting['is_breaking']) ? (int) $setting['is_breaking'] : 0;
                $setting['is_repeated'] = isset($setting['is_repeated']) ? (int) $setting['is_repeated'] : 0;
                $setting['allow_comment'] = isset($setting['allow_comment']) ? (int) $setting['allow_comment'] : 0;
                $setting['allow_share'] = isset($setting['allow_share']) ? (int) $setting['allow_share'] : 0;
                $setting['allow_download'] = isset($setting['allow_download']) ? (int) $setting['allow_download'] : 0;
                $this->merge(['content_setting' => $setting]);
            }
        }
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
            'code' => 'nullable|string|max:50|unique:charity_activities,code',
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
            'thumbnail' => 'nullable',
            'banner' => 'nullable',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:0',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.is_public' => 'nullable|integer|in:0,1',
            'content_setting.is_featured' => 'nullable|integer|in:0,1',
            'content_setting.is_breaking' => 'nullable|integer|in:0,1',
            'content_setting.is_repeated' => 'nullable|integer|in:0,1',
            'content_setting.allow_comment' => 'nullable|integer|in:0,1',
            'content_setting.allow_share' => 'nullable|integer|in:0,1',
            'content_setting.allow_download' => 'nullable|integer|in:0,1',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    private function updateRules(): array
    {
        $code = $this->route('code');

        return [
            'version' => 'required|integer|min:1',
            'fund_id' => 'nullable|integer|exists:donation_funds,id',
            'type' => ['required', Rule::enum(CharityActivityType::class)],
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('charity_activities', 'slug')->ignore($code, 'code'),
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
            'thumbnail' => 'nullable',
            'banner' => 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:0',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.is_public' => 'nullable|integer|in:0,1',
            'content_setting.is_featured' => 'nullable|integer|in:0,1',
            'content_setting.is_breaking' => 'nullable|integer|in:0,1',
            'content_setting.is_repeated' => 'nullable|integer|in:0,1',
            'content_setting.allow_comment' => 'nullable|integer|in:0,1',
            'content_setting.allow_share' => 'nullable|integer|in:0,1',
            'content_setting.allow_download' => 'nullable|integer|in:0,1',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'code.string' => 'Mã định danh phải là chuỗi ký tự.',
            'code.max' => 'Mã định danh không được vượt quá 50 ký tự.',
            'code.unique' => 'Mã định danh đã tồn tại trên hệ thống.',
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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
