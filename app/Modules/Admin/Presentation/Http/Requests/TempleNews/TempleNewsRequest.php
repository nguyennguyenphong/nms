<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleNews;

use App\Models\TempleNews;
use App\Modules\Admin\Domain\Enums\NotificationMethod;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleNewsRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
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
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    /**
     * Handle a failed validation attempt and flash custom toast error.
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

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

        if ($this->has('video_url')) {
            $videoUrl = trim((string) $this->input('video_url'));
            $this->merge([
                'video_url' => $videoUrl !== '' ? $videoUrl : null,
            ]);
        }

        if ($this->has('published_at')) {
            $publishedAt = trim((string) $this->input('published_at'));
            $this->merge([
                'published_at' => $publishedAt !== '' ? $publishedAt : null,
            ]);
        }

        if ($this->has('content_setting')) {
            $setting = $this->input('content_setting');

            if (is_array($setting)) {
                if (empty($setting['slug'])) {
                    $baseForSlug = $this->input('slug') ?: ($setting['meta_title'] ?? $this->input('title') ?? 'news');
                    $setting['slug'] = Str::slug($baseForSlug).'-settings';
                }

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

    private function updatePrepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        if ($this->has('video_url')) {
            $videoUrl = trim((string) $this->input('video_url'));
            $this->merge([
                'video_url' => $videoUrl !== '' ? $videoUrl : null,
            ]);
        }

        if ($this->has('published_at')) {
            $publishedAt = trim((string) $this->input('published_at'));
            $this->merge([
                'published_at' => $publishedAt !== '' ? $publishedAt : null,
            ]);
        }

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

        $this->merge([
            'remove_thumbnail' => $this->input('remove_thumbnail') === '1' || $this->input('remove_thumbnail') === 1 || $this->input('remove_thumbnail') === true ? 1 : 0,
            'remove_banner' => $this->input('remove_banner') === '1' || $this->input('remove_banner') === 1 || $this->input('remove_banner') === true ? 1 : 0,
        ]);
    }

    private function storeRules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
            'category_id' => 'required|integer|exists:temple_news_categories,id',
            'title' => 'required|string|min:5|max:255',
            'slug' => 'nullable|string|max:255',
            'summary' => 'required|string|max:2000',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:500',
            'author_id' => 'nullable|integer|exists:users,id',
            'priority_level' => 'nullable|integer|in:0,1,2',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'published_at' => 'nullable|date|after:now',
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1',
            'content_setting.is_public' => 'nullable|integer|in:0,1',
            'content_setting.is_featured' => 'nullable|integer|in:0,1',
            'content_setting.is_breaking' => 'nullable|integer|in:0,1',
            'content_setting.is_repeated' => 'nullable|integer|in:0,1',
            'content_setting.allow_comment' => 'nullable|integer|in:0,1',
            'content_setting.allow_share' => 'nullable|integer|in:0,1',
            'content_setting.allow_download' => 'nullable|integer|in:0,1',
            'content_setting.notification_method' => ['nullable', 'max:30', Rule::enum(NotificationMethod::class)],
            'content_setting.slug' => 'nullable|string|max:191',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    private function updateRules(): array
    {
        $code = $this->route('code');
        $currentNews = $code ? TempleNews::where('code', $code)->first() : null;

        return [
            'category_id' => 'required|integer|exists:temple_news_categories,id',
            'title' => 'required|string|min:5|max:255',
            'slug' => 'nullable|string|max:255',
            'summary' => 'required|string|max:2000',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:500',
            'author_id' => 'nullable|integer|exists:users,id',
            'priority_level' => 'nullable|integer|in:0,1,2',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'published_at' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($currentNews) {
                    if (empty($value)) {
                        return;
                    }

                    try {
                        $parsedDate = Carbon::parse($value);
                    } catch (\Throwable $e) {
                        $fail('Ngày giờ xuất bản không đúng định dạng ngày giờ.');

                        return;
                    }

                    // If existing news has published_at and the submitted value matches, allow keeping it
                    if ($currentNews && $currentNews->published_at && $parsedDate->equalTo($currentNews->published_at)) {
                        return;
                    }

                    // Otherwise if modified or newly assigned, must be greater than current time
                    if ($parsedDate->lte(now())) {
                        $fail('Ngày giờ xuất bản phải lớn hơn thời gian hiện tại.');
                    }
                },
            ],
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'version' => 'required|integer|min:1',
            'content_setting' => 'nullable|array',
            'content_setting.sort_order' => 'nullable|integer|min:1',
            'content_setting.notification_method' => ['nullable', Rule::enum(NotificationMethod::class)],
            'content_setting.is_public' => 'nullable|integer|in:0,1',
            'content_setting.is_featured' => 'nullable|integer|in:0,1',
            'content_setting.is_breaking' => 'nullable|integer|in:0,1',
            'content_setting.is_repeated' => 'nullable|integer|in:0,1',
            'content_setting.allow_comment' => 'nullable|integer|in:0,1',
            'content_setting.allow_share' => 'nullable|integer|in:0,1',
            'content_setting.allow_download' => 'nullable|integer|in:0,1',
            'content_setting.slug' => 'nullable|string|max:191',
            'content_setting.meta_title' => 'nullable|string|max:255',
            'content_setting.meta_description' => 'nullable|string|max:500',
            'content_setting.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'code.string' => 'Mã định danh tin tức phải là chuỗi ký tự.',
            'code.max' => 'Mã định danh tin tức không được vượt quá 50 ký tự.',
            'category_id.required' => 'Vui lòng chọn danh mục tin tức.',
            'category_id.integer' => 'Danh mục tin tức không hợp lệ.',
            'category_id.exists' => 'Danh mục tin tức được chọn không tồn tại.',
            'title.required' => 'Tiêu đề tin tức không được để trống.',
            'title.string' => 'Tiêu đề tin tức phải là chuỗi ký tự.',
            'title.min' => 'Tiêu đề tin tức phải từ 5 ký tự trở lên.',
            'title.max' => 'Tiêu đề tin tức không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'summary.required' => 'Tóm tắt bài viết không được để trống.',
            'summary.string' => 'Tóm tắt bài viết phải là chuỗi ký tự.',
            'summary.max' => 'Tóm tắt bài viết không được vượt quá 2000 ký tự.',
            'content.required' => 'Nội dung chi tiết bài viết không được để trống.',
            'content.string' => 'Nội dung chi tiết bài viết phải là chuỗi ký tự.',
            'video_url.url' => 'Đường dẫn video phải là một URL hợp lệ (ví dụ: https://youtube.com/...).',
            'video_url.max' => 'Đường dẫn video không được vượt quá 500 ký tự.',
            'author_id.exists' => 'Tác giả được chọn không tồn tại trong hệ thống.',
            'priority_level.in' => 'Mức độ ưu tiên không hợp lệ.',
            'status.required' => 'Trạng thái xuất bản không được để trống.',
            'status.in' => 'Trạng thái xuất bản không hợp lệ (chỉ chấp nhận: Lưu nháp, Công khai, Lưu trữ).',
            'published_at.date' => 'Ngày giờ xuất bản không đúng định dạng ngày giờ.',
            'published_at.after' => 'Ngày giờ xuất bản phải lớn hơn thời gian hiện tại.',
            'thumbnail.image' => 'Ảnh đại diện tin tức phải là tệp hình ảnh.',
            'thumbnail.mimes' => 'Ảnh đại diện tin tức phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện tin tức không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner tin tức phải là tệp hình ảnh.',
            'banner.mimes' => 'Ảnh banner tin tức phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Dung lượng ảnh banner tin tức không được vượt quá 5MB.',
            'content_setting.sort_order.min' => 'Thứ tự sắp xếp phải từ 1 trở lên.',
            'content_setting.notification_method.in' => 'Phương thức thông báo không hợp lệ.',
            'content_setting.meta_title.max' => 'Tiêu đề SEO không được vượt quá 255 ký tự.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục tin tức.',
            'category_id.integer' => 'Danh mục tin tức không hợp lệ.',
            'category_id.exists' => 'Danh mục tin tức được chọn không tồn tại.',
            'title.required' => 'Tiêu đề tin tức không được để trống.',
            'title.string' => 'Tiêu đề tin tức phải là chuỗi ký tự.',
            'title.min' => 'Tiêu đề tin tức phải từ 5 ký tự trở lên.',
            'title.max' => 'Tiêu đề tin tức không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'summary.required' => 'Tóm tắt bài viết không được để trống.',
            'summary.string' => 'Tóm tắt bài viết phải là chuỗi ký tự.',
            'summary.max' => 'Tóm tắt bài viết không được vượt quá 2000 ký tự.',
            'content.required' => 'Nội dung chi tiết bài viết không được để trống.',
            'content.string' => 'Nội dung chi tiết bài viết phải là chuỗi ký tự.',
            'video_url.url' => 'Đường dẫn video phải là một URL hợp lệ (ví dụ: https://youtube.com/...).',
            'video_url.max' => 'Đường dẫn video không được vượt quá 500 ký tự.',
            'author_id.exists' => 'Tác giả được chọn không tồn tại trong hệ thống.',
            'priority_level.in' => 'Mức độ ưu tiên không hợp lệ.',
            'status.required' => 'Trạng thái xuất bản không được để trống.',
            'status.in' => 'Trạng thái xuất bản không hợp lệ (chỉ chấp nhận: Lưu nháp, Công khai, Lưu trữ).',
            'published_at.date' => 'Ngày giờ xuất bản không đúng định dạng ngày giờ.',
            'thumbnail.image' => 'Ảnh đại diện tin tức phải là tệp hình ảnh.',
            'thumbnail.mimes' => 'Ảnh đại diện tin tức phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện tin tức không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner tin tức phải là tệp hình ảnh.',
            'banner.mimes' => 'Ảnh banner tin tức phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Dung lượng ảnh banner tin tức không được vượt quá 5MB.',
            'version.required' => 'Thiếu thông tin phiên bản dữ liệu (version).',
            'version.integer' => 'Phiên bản dữ liệu phải là số nguyên.',
            'content_setting.sort_order.min' => 'Thứ tự sắp xếp phải từ 1 trở lên.',
            'content_setting.notification_method.in' => 'Phương thức thông báo không hợp lệ.',
            'content_setting.meta_title.max' => 'Tiêu đề SEO không được vượt quá 255 ký tự.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
