<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleEvent;

use App\Models\TempleInfo;
use App\Modules\Admin\Domain\Enums\EventType;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleEventRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation by auto-generating the slug and sanitizing formats.
     */
    protected function prepareForValidation(): void
    {
        if ($this->isUpdateRequest()) {
            $this->updatePrepareForValidation();

            return;
        }

        $this->storePrepareForValidation();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    /**
     * Get custom error messages for defined validation rules.
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    /**
     * Handle a failed validation attempt and flash custom toast metadata.
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = ! empty($errorArray)
            ? $errorArray[0]
            : 'Dữ liệu chỉnh sửa không hợp lệ. Vui lòng kiểm tra lại.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }

    private function storePrepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        /**
         * Validate content setting
         */
        if ($this->has('content_setting')) {
            $setting = $this->input('content_setting');

            if (empty($setting['slug'])) {
                $baseForSlug = $this->input('slug') ?: ($setting['meta_title'] ?? $this->input('title') ?? 'event');
                $setting['slug'] = Str::slug($baseForSlug).'-settings';
            }

            foreach ([
                'is_public',
                'is_featured',
                'is_breaking',
                'is_repeated',
                'allow_comment',
                'allow_share',
                'allow_download',
            ] as $field) {
                $setting[$field] = $this->normalizeBooleanInput($setting[$field] ?? false);
            }

            $this->merge(['content_setting' => $setting]);
        }
    }

    private function updatePrepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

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
                ] as $field) {
                    $setting[$field] = $this->normalizeBooleanInput($setting[$field] ?? false);
                }

                $this->merge(['content_setting' => $setting]);
            }
        }

        $this->merge([
            'remove_thumbnail' => $this->normalizeBooleanInput($this->input('remove_thumbnail', false)),
            'remove_banner' => $this->normalizeBooleanInput($this->input('remove_banner', false)),
        ]);
    }

    private function storeRules(): array
    {
        $contactRule = $this->hasTempleInfoContact() ? 'nullable' : 'required';

        return [
            'event_category_id' => 'required|integer|exists:temple_event_categories,id',
            'title' => 'required|string|min:5|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'event_type' => ['required', Rule::enum(EventType::class)],
            'status' => [
                'required',
                Rule::enum(PublicationStatus::class)->only([
                    PublicationStatus::DRAFT,
                    PublicationStatus::PUBLISHED,
                ]),
            ],
            'location' => 'required|string',
            'map_latitude' => 'nullable|numeric',
            'map_longitude' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'requires_approval' => 'nullable|boolean',
            'requires_registration' => 'nullable|boolean',
            'max_participants' => 'nullable|integer|min:1',
            'contact_person' => "{$contactRule}|string",
            'contact_phone' => "{$contactRule}|string",
            'contact_email' => "{$contactRule}|email",
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1',
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.notification_method' => 'nullable|string|max:30|in:none,email,sms',
            'content_setting.slug' => 'nullable|string|max:191',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:255',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    private function updateRules(): array
    {
        $contactRule = $this->hasTempleInfoContact() ? 'nullable' : 'required';

        return [
            'event_category_id' => 'required|integer|exists:temple_event_categories,id',
            'title' => 'required|string|min:5|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'event_type' => ['required', Rule::enum(EventType::class)],
            'status' => [
                'required',
                Rule::enum(PublicationStatus::class)->only([
                    PublicationStatus::DRAFT,
                    PublicationStatus::PUBLISHED,
                ]),
            ],
            'location' => 'required|string',
            'map_latitude' => 'nullable|numeric',
            'map_longitude' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'requires_approval' => 'nullable|boolean',
            'requires_registration' => 'nullable|boolean',
            'max_participants' => 'nullable|integer|min:1',
            'contact_person' => "{$contactRule}|string",
            'contact_phone' => "{$contactRule}|string",
            'contact_email' => "{$contactRule}|email",
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'version' => 'required|integer',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1',
            'content_setting.notification_method' => 'nullable|string|in:none,email,sms',
            'content_setting.is_public' => 'nullable|boolean',
            'content_setting.is_featured' => 'nullable|boolean',
            'content_setting.is_breaking' => 'nullable|boolean',
            'content_setting.is_repeated' => 'nullable|boolean',
            'content_setting.allow_comment' => 'nullable|boolean',
            'content_setting.allow_share' => 'nullable|boolean',
            'content_setting.allow_download' => 'nullable|boolean',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string',
            'content_setting.meta_keywords' => 'nullable|string',
        ];
    }

    private function storeMessages(): array
    {
        $contactRule = $this->hasTempleInfoContact() ? 'nullable' : 'required';

        return [
            'event_category_id.required' => 'Vui lòng chọn danh mục sự kiện.',
            'event_category_id.exists' => 'Danh mục sự kiện được chọn không hợp lệ.',
            'title.required' => 'Tiêu đề sự kiện không được để trống.',
            'title.min' => 'Tiêu đề phải từ 5 ký tự trở lên.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được quá 255 ký tự.',
            'description.required' => 'Mô tả không được để trống.',
            'content.required' => 'Nội dung chi tiết không được để trống.',
            'event_type.required' => 'Loại sự kiện không được để trống.',
            'status.required' => 'Trạng thái không được để trống.',
            'location.required' => 'Địa điểm không được để trống.',
            'start_date.required' => 'Ngày bắt đầu không được để trống.',
            'end_date.required' => 'Ngày kết thúc không được để trống.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
            'contact_person.required' => 'Người liên hệ không được để trống.',
            'contact_phone.required' => 'Số điện thoại không được để trống.',
            'contact_email.required' => 'Email liên hệ không được để trống.',
            'contact_email.email' => 'Định dạng email liên hệ không hợp lệ.',
            'thumbnail.image' => 'Ảnh đại diện sự kiện phải là định dạng hình ảnh.',
            'thumbnail.mimes' => 'Ảnh đại diện sự kiện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện sự kiện không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner sự kiện phải là định dạng hình ảnh.',
            'banner.mimes' => 'Ảnh banner sự kiện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Dung lượng ảnh banner sự kiện không được vượt quá 5MB.',
            'content_setting.required' => 'Cấu hình nội dung không được để trống.',
            'content_setting.sort_order.required' => 'Thứ tự sắp xếp không được để trống.',
            'content_setting.sort_order.min' => 'Thứ tự sắp xếp phải từ 1 trở lên.',
            'content_setting.slug.required' => 'Slug cấu hình không được để trống.',
            'content_setting.slug.unique' => 'Slug cấu hình này đã tồn tại.',
        ];
    }

    private function updateMessages(): array
    {
        $contactRule = $this->hasTempleInfoContact() ? 'nullable' : 'required';

        return [
            'event_category_id.required' => 'Vui lòng chọn danh mục sự kiện.',
            'event_category_id.exists' => 'Danh mục sự kiện được chọn không hợp lệ.',
            'title.required' => 'Tiêu đề sự kiện không được để trống.',
            'title.min' => 'Tiêu đề phải từ 5 ký tự trở lên.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được quá 255 ký tự.',
            'description.required' => 'Mô tả không được để trống.',
            'content.required' => 'Nội dung chi tiết không được để trống.',
            'event_type.required' => 'Loại sự kiện không được để trống.',
            'status.required' => 'Trạng thái không được để trống.',
            'location.required' => 'Địa điểm không được để trống.',
            'start_date.required' => 'Ngày bắt đầu không được để trống.',
            'end_date.required' => 'Ngày kết thúc không được để trống.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
            'contact_person.required' => 'Người liên hệ không được để trống.',
            'contact_phone.required' => 'Số điện thoại không được để trống.',
            'contact_email.required' => 'Email liên hệ không được để trống.',
            'contact_email.email' => 'Định dạng email liên hệ không hợp lệ.',
            'thumbnail.image' => 'Ảnh đại diện sự kiện phải là định dạng hình ảnh.',
            'thumbnail.mimes' => 'Ảnh đại diện sự kiện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện sự kiện không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner sự kiện phải là định dạng hình ảnh.',
            'banner.mimes' => 'Ảnh banner sự kiện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Dung lượng ảnh banner sự kiện không được vượt quá 5MB.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
