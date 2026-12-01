<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleGallery;

use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;

class TempleGalleryRequest extends BaseFormRequest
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
     * Custom Vietnamese validation messages.
     */
    public function messages(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateMessages()
            : $this->storeMessages();
    }

    /**
     * Handle failed validation and redirect back with toast error.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.',
                'errors' => $validator->errors(),
            ], 422));
        }

        $firstError = $validator->errors()->first();

        session()->flash('toast', [
            'type' => 'error',
            'title' => 'Lỗi xác thực dữ liệu',
            'message' => $firstError ?: 'Vui lòng kiểm tra lại các trường thông tin.',
        ]);

        throw new HttpResponseException(
            redirect()->back()->withInput()->withErrors($validator)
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

        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => $this->boolean('is_featured') ? 1 : 0,
            ]);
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

        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => $this->boolean('is_featured') ? 1 : 0,
            ]);
        }

        if ($this->has('remove_thumbnail')) {
            $this->merge([
                'remove_thumbnail' => $this->boolean('remove_thumbnail') ? 1 : 0,
            ]);
        }

        if ($this->has('remove_banner')) {
            $this->merge([
                'remove_banner' => $this->boolean('remove_banner') ? 1 : 0,
            ]);
        }
    }

    private function storeRules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
            'gallery_category_id' => 'required|integer|exists:temple_gallery_categories,id',
            'title' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'content' => 'nullable|string',
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'photographer' => 'nullable|string|max:100',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'is_featured' => 'nullable|integer|in:0,1',
            'display_order' => 'nullable|integer|min:0',
            'photos' => 'nullable|array|max:50',
            'photos.*' => 'file|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            'videos' => 'nullable|array|max:2',
            'videos.*' => 'file|mimes:mp4,mov,webm,m4v,avi|max:102400',
        ];
    }

    private function updateRules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'version' => 'required|integer|min:1',
            'gallery_category_id' => 'required|integer|exists:temple_gallery_categories,id',
            'title' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'content' => 'nullable|string',
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'banner' => $this->hasFile('banner') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'photographer' => 'nullable|string|max:100',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'is_featured' => 'nullable|integer|in:0,1',
            'display_order' => 'nullable|integer|min:0',
            'photos' => 'nullable|array|max:50',
            'photos.*' => 'file|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            'videos' => 'nullable|array|max:2',
            'videos.*' => 'file|mimes:mp4,mov,webm,m4v,avi|max:102400',
            'removed_item_ids' => 'nullable|array',
            'removed_item_ids.*' => 'integer|exists:temple_gallery_items,id',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'gallery_category_id.required' => 'Vui lòng chọn danh mục bộ sưu tập.',
            'gallery_category_id.exists' => 'Danh mục bộ sưu tập đã chọn không tồn tại.',
            'title.required' => 'Tiêu đề bộ sưu tập là bắt buộc.',
            'title.min' => 'Tiêu đề bộ sưu tập phải có ít nhất 3 ký tự.',
            'title.max' => 'Tiêu đề bộ sưu tập không được vượt quá 255 ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả ngắn không được vượt quá 2000 ký tự.',
            'thumbnail.image' => 'Ảnh đại diện phải là tệp hình ảnh hợp lệ.',
            'thumbnail.mimes' => 'Ảnh đại diện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Kích thước ảnh đại diện không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner phải là tệp hình ảnh hợp lệ.',
            'banner.mimes' => 'Ảnh banner phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Kích thước ảnh banner không được vượt quá 5MB.',
            'event_date.date' => 'Ngày diễn ra sự kiện không đúng định dạng ngày tháng.',
            'location.max' => 'Địa điểm không được vượt quá 255 ký tự.',
            'photographer.max' => 'Tên người chụp không được vượt quá 100 ký tự.',
            'status.required' => 'Trạng thái bộ sưu tập là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ (chỉ chấp nhận: Bản nháp, Đã xuất bản, Lưu trữ).',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên.',
            'display_order.min' => 'Thứ tự hiển thị không được nhỏ hơn 0.',
            'photos.max' => 'Bộ sưu tập chỉ được tải lên tối đa 50 hình ảnh.',
            'photos.*.image' => 'Tệp ảnh trong bộ sưu tập phải là định dạng hình ảnh hợp lệ.',
            'photos.*.mimes' => 'Hình ảnh phải có định dạng: jpeg, jpg, png, webp, gif.',
            'photos.*.max' => 'Mỗi hình ảnh không được vượt quá 10MB.',
            'videos.max' => 'Bộ sưu tập chỉ được tải lên tối đa 2 video.',
            'videos.*.mimes' => 'Video phải có định dạng: mp4, mov, webm, m4v, avi.',
            'videos.*.max' => 'Mỗi video không được vượt quá 100MB.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'code.required' => 'Mã định danh bộ sưu tập là bắt buộc.',
            'version.required' => 'Phiên bản bản ghi là bắt buộc để kiểm tra đồng thời.',
            'gallery_category_id.required' => 'Vui lòng chọn danh mục bộ sưu tập.',
            'gallery_category_id.exists' => 'Danh mục bộ sưu tập đã chọn không tồn tại.',
            'title.required' => 'Tiêu đề bộ sưu tập là bắt buộc.',
            'title.min' => 'Tiêu đề bộ sưu tập phải có ít nhất 3 ký tự.',
            'title.max' => 'Tiêu đề bộ sưu tập không được vượt quá 255 ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả ngắn không được vượt quá 2000 ký tự.',
            'thumbnail.image' => 'Ảnh đại diện phải là tệp hình ảnh hợp lệ.',
            'thumbnail.mimes' => 'Ảnh đại diện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Kích thước ảnh đại diện không được vượt quá 5MB.',
            'banner.image' => 'Ảnh banner phải là tệp hình ảnh hợp lệ.',
            'banner.mimes' => 'Ảnh banner phải có định dạng: jpeg, jpg, png, webp, gif.',
            'banner.max' => 'Kích thước ảnh banner không được vượt quá 5MB.',
            'event_date.date' => 'Ngày diễn ra sự kiện không đúng định dạng ngày tháng.',
            'location.max' => 'Địa điểm không được vượt quá 255 ký tự.',
            'photographer.max' => 'Tên người chụp không được vượt quá 100 ký tự.',
            'status.required' => 'Trạng thái bộ sưu tập là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ (chỉ chấp nhận: Bản nháp, Đã xuất bản, Lưu trữ).',
            'display_order.integer' => 'Thứ tự hiển thị phải là số nguyên.',
            'display_order.min' => 'Thứ tự hiển thị không được nhỏ hơn 0.',
            'photos.max' => 'Bộ sưu tập chỉ được tải lên tối đa 50 hình ảnh.',
            'photos.*.image' => 'Tệp ảnh trong bộ sưu tập phải là định dạng hình ảnh hợp lệ.',
            'photos.*.mimes' => 'Hình ảnh phải có định dạng: jpeg, jpg, png, webp, gif.',
            'photos.*.max' => 'Mỗi hình ảnh không được vượt quá 10MB.',
            'videos.max' => 'Bộ sưu tập chỉ được tải lên tối đa 2 video.',
            'videos.*.mimes' => 'Video phải có định dạng: mp4, mov, webm, m4v, avi.',
            'videos.*.max' => 'Mỗi video không được vượt quá 100MB.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
