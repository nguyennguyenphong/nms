<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleGalleryCategory;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;

class TempleGalleryCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->isUpdateRequest()) {
            $this->updatePrepareForValidation();

            return;
        }

        $this->storePrepareForValidation();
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
    }

    private function updatePrepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        $this->merge([
            'remove_cover_image' => $this->input('remove_cover_image') === '1' || $this->input('remove_cover_image') === 1 || $this->input('remove_cover_image') === true ? 1 : 0,
        ]);
    }

    private function storeRules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
            'parent_id' => 'nullable|integer|exists:temple_gallery_categories,id',
            'gallery_category_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => $this->hasFile('cover_image') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
        ];
    }

    private function updateRules(): array
    {
        return [
            'parent_id' => 'nullable|integer|exists:temple_gallery_categories,id',
            'gallery_category_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => $this->hasFile('cover_image') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_cover_image' => 'nullable|boolean',
            'is_active' => 'required|integer|in:0,1',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'version' => 'required|integer',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'parent_id.exists' => 'Danh mục cha được chọn không tồn tại trong hệ thống.',
            'gallery_category_name.required' => 'Tên danh mục bộ sưu tập không được để trống.',
            'gallery_category_name.string' => 'Tên danh mục bộ sưu tập phải là chuỗi ký tự.',
            'gallery_category_name.min' => 'Tên danh mục bộ sưu tập phải từ 3 ký tự trở lên.',
            'gallery_category_name.max' => 'Tên danh mục bộ sưu tập không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả không được vượt quá 2000 ký tự.',
            'cover_image.image' => 'Ảnh bìa danh mục phải là tệp hình ảnh.',
            'cover_image.mimes' => 'Ảnh bìa danh mục phải có định dạng: jpeg, jpg, png, webp, gif.',
            'cover_image.max' => 'Dung lượng ảnh bìa danh mục không được vượt quá 5MB.',
            'is_active.required' => 'Trạng thái hoạt động không được để trống.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
            'display_order.min' => 'Thứ tự hiển thị phải từ 1 trở lên.',
            'display_order.max' => 'Thứ tự hiển thị không được vượt quá 9998.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'parent_id.exists' => 'Danh mục cha được chọn không tồn tại trong hệ thống.',
            'gallery_category_name.required' => 'Tên danh mục bộ sưu tập không được để trống.',
            'gallery_category_name.string' => 'Tên danh mục bộ sưu tập phải là chuỗi ký tự.',
            'gallery_category_name.min' => 'Tên danh mục bộ sưu tập phải từ 3 ký tự trở lên.',
            'gallery_category_name.max' => 'Tên danh mục bộ sưu tập không được vượt quá 255 ký tự.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả không được vượt quá 2000 ký tự.',
            'cover_image.image' => 'Ảnh bìa danh mục phải là tệp hình ảnh.',
            'cover_image.mimes' => 'Ảnh bìa danh mục phải có định dạng: jpeg, jpg, png, webp, gif.',
            'cover_image.max' => 'Dung lượng ảnh bìa danh mục không được vượt quá 5MB.',
            'is_active.required' => 'Trạng thái hoạt động không được để trống.',
            'is_active.in' => 'Trạng thái hoạt động không hợp lệ.',
            'display_order.min' => 'Thứ tự hiển thị phải từ 1 trở lên.',
            'display_order.max' => 'Thứ tự hiển thị không được vượt quá 9998.',
            'version.required' => 'Thiếu thông tin phiên bản dữ liệu (version).',
            'version.integer' => 'Phiên bản dữ liệu phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
