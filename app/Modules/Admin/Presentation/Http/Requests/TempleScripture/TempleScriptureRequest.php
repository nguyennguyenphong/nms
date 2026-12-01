<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleScripture;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TempleScriptureRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs([
            'is_featured',
            'is_public',
            'is_downloaded',
            'remove_pdf_url',
            'remove_epub_url',
            'remove_cover_image',
        ]);
    }

    public function authorize(): bool
    {
        return true;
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
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Đã có lỗi xảy ra, vui lòng kiểm tra lại dữ liệu.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $message,
                ])
        );
    }

    private function storeRules(): array
    {
        return [
            'category_id' => 'required|integer|exists:temple_scripture_categories,id',
            'title' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'translator' => 'nullable|string|max:255',
            'summary' => 'required|string',
            'content' => 'nullable|string',
            'pdf_url' => $this->hasFile('pdf_url') ? 'file|mimes:pdf|max:51200' : 'nullable',
            'pdf_file_size' => 'nullable|integer|min:0',
            'pdf_page_count' => 'nullable|integer|min:0',
            'epub_url' => $this->hasFile('epub_url') ? 'file|mimes:epub,zip|max:51200' : 'nullable',
            'cover_image' => $this->hasFile('cover_image') ? 'file|image|mimes:jpeg,jpg,png,webp|max:5120' : 'nullable',
            'download_count' => 'nullable|integer|min:0',
            'view_count' => 'nullable|integer|min:0',
            'is_featured' => 'required|boolean',
            'is_public' => 'required|boolean',
            'is_downloaded' => 'nullable|boolean',
            'remove_pdf_url' => 'nullable|boolean',
            'remove_epub_url' => 'nullable|boolean',
            'remove_cover_image' => 'nullable|boolean',
        ];
    }

    private function updateRules(): array
    {
        return [
            'category_id' => 'required|integer|exists:temple_scripture_categories,id',
            'title' => 'required|string|min:2|max:255',
            'slug' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'translator' => 'nullable|string|max:255',
            'summary' => 'required|string',
            'content' => 'nullable|string',
            'pdf_url' => $this->hasFile('pdf_url') ? 'file|mimes:pdf|max:51200' : 'nullable',
            'pdf_file_size' => 'nullable|integer|min:0',
            'pdf_page_count' => 'nullable|integer|min:0',
            'epub_url' => $this->hasFile('epub_url') ? 'file|mimes:epub,zip|max:51200' : 'nullable',
            'cover_image' => $this->hasFile('cover_image') ? 'file|image|mimes:jpeg,jpg,png,webp|max:5120' : 'nullable',
            'download_count' => 'nullable|integer|min:0',
            'view_count' => 'nullable|integer|min:0',
            'is_featured' => 'required|boolean',
            'is_public' => 'required|boolean',
            'is_downloaded' => 'nullable|boolean',
            'remove_pdf_url' => 'nullable|boolean',
            'remove_epub_url' => 'nullable|boolean',
            'remove_cover_image' => 'nullable|boolean',
            'version' => 'required|integer|min:1',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục kinh sách.',
            'category_id.exists' => 'Danh mục kinh sách không tồn tại.',
            'title.required' => 'Vui lòng nhập tiêu đề kinh sách.',
            'title.min' => 'Tiêu đề kinh sách phải có ít nhất 2 ký tự.',
            'title.max' => 'Tiêu đề kinh sách không được quá 255 ký tự.',
            'slug.string' => 'Slug phải là chuỗi ký tự.',
            'slug.max' => 'Slug không được quá 255 ký tự.',
            'summary.required' => 'Vui lòng nhập tóm tắt kinh sách.',
            'is_featured.required' => 'Vui lòng chọn trạng thái nổi bật.',
            'is_featured.boolean' => 'Trạng thái nổi bật không hợp lệ.',
            'is_public.required' => 'Vui lòng chọn trạng thái công khai.',
            'is_public.boolean' => 'Trạng thái công khai không hợp lệ.',
            'cover_image.mimes' => 'Ảnh bìa kinh sách phải có định dạng: jpeg, jpg, png, webp.',
            'cover_image.max' => 'Ảnh bìa kinh sách không vượt quá 5MB.',
            'pdf_url.mimes' => 'Tệp đính kèm PDF phải có định dạng PDF.',
            'pdf_url.max' => 'Tệp đính kèm PDF không vượt quá 50MB.',
            'epub_url.mimes' => 'Tệp đính kèm EPUB phải có định dạng EPUB hoặc ZIP.',
            'epub_url.max' => 'Tệp đính kèm EPUB không vượt quá 50MB.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục kinh sách.',
            'category_id.exists' => 'Danh mục kinh sách không tồn tại.',
            'title.required' => 'Vui lòng nhập tiêu đề kinh sách.',
            'title.min' => 'Tiêu đề kinh sách phải có ít nhất 2 ký tự.',
            'title.max' => 'Tiêu đề kinh sách không được quá 255 ký tự.',
            'slug.string' => 'Slug phải là chuỗi ký tự.',
            'slug.max' => 'Slug không được quá 255 ký tự.',
            'summary.required' => 'Vui lòng nhập tóm tắt kinh sách.',
            'is_featured.required' => 'Vui lòng chọn trạng thái nổi bật.',
            'is_featured.boolean' => 'Trạng thái nổi bật không hợp lệ.',
            'is_public.required' => 'Vui lòng chọn trạng thái công khai.',
            'is_public.boolean' => 'Trạng thái công khai không hợp lệ.',
            'version.required' => 'Thiếu thông tin phiên bản dữ liệu.',
            'version.integer' => 'Phiên bản dữ liệu không hợp lệ.',
            'cover_image.mimes' => 'Ảnh bìa kinh sách phải có định dạng: jpeg, jpg, png, webp.',
            'cover_image.max' => 'Ảnh bìa kinh sách không vượt quá 5MB.',
            'pdf_url.mimes' => 'Tệp đính kèm PDF phải có định dạng PDF.',
            'pdf_url.max' => 'Tệp đính kèm PDF không vượt quá 50MB.',
            'epub_url.mimes' => 'Tệp đính kèm EPUB phải có định dạng EPUB hoặc ZIP.',
            'epub_url.max' => 'Tệp đính kèm EPUB không vượt quá 50MB.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
