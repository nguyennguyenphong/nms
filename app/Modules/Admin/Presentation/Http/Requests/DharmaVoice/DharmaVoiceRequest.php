<?php

namespace App\Modules\Admin\Presentation\Http\Requests\DharmaVoice;

use App\Modules\Admin\Domain\Enums\DharmaVoiceMediaType;
use App\Modules\Admin\Domain\Enums\PublicationStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DharmaVoiceRequest extends BaseFormRequest
{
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

        foreach (['has_account', 'is_featured', 'remove_media_file', 'remove_thumbnail'] as $field) {
            if ($this->exists($field)) {
                $this->merge([$field => $this->normalizeBooleanInput($this->input($field))]);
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

    protected function failedValidation(Validator $validator)
    {
        return $this->isUpdateRequest()
            ? $this->updateFailedValidation($validator)
            : $this->storeFailedValidation($validator);
    }

    private function storeRules(): array
    {
        return [
            'category_id' => 'required|integer|exists:temple_dharma_voice_categories,id',
            'has_account' => 'nullable|boolean',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'monastic_name' => 'nullable|string|max:255',
            'title' => 'required|string|min:3|max:500',
            'slug' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'type' => ['required', Rule::enum(DharmaVoiceMediaType::class)],
            'media_source' => 'nullable|string|in:url,upload',
            'media_url' => 'nullable|string|max:500',
            'media_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mp4,webm,aac,pdf|max:102400',
            'duration' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
        ];
    }

    private function updateRules(): array
    {
        return [
            'category_id' => 'required|integer|exists:temple_dharma_voice_categories,id',
            'has_account' => 'nullable|boolean',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'monastic_name' => 'nullable|string|max:255',
            'title' => 'required|string|min:3|max:500',
            'slug' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'type' => ['required', Rule::enum(DharmaVoiceMediaType::class)],
            'media_source' => 'nullable|string|in:url,upload',
            'media_url' => 'nullable|string|max:500',
            'media_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mp4,webm,aac,pdf|max:102400',
            'remove_media_file' => 'nullable|boolean',
            'duration' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'thumbnail' => $this->hasFile('thumbnail') ? 'file|image|mimes:jpeg,jpg,png,webp,gif|max:5120' : 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'version' => 'nullable|integer',
        ];
    }

    private function storeMessages(): array
    {
        return [
            'category_id.required' => 'Danh mục pháp âm không được để trống.',
            'category_id.exists' => 'Danh mục pháp âm không tồn tại.',
            'monastic_id.exists' => 'Giảng sư thuyết pháp không tồn tại.',
            'title.required' => 'Tiêu đề pháp âm không được để trống.',
            'title.min' => 'Tiêu đề phải từ 3 ký tự trở lên.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'type.required' => 'Định dạng phương tiện (Type) không được để trống.',
            'media_url.string' => 'Đường dẫn liên kết tệp tin/media phải là chuỗi ký tự.',
            'media_file.file' => 'Tệp tin đa phương tiện tải lên không hợp lệ.',
            'media_file.mimes' => 'Định dạng tệp tin media hợp lệ: mp3, wav, ogg, m4a, mp4, webm, aac, pdf.',
            'media_file.max' => 'Dung lượng tệp tin media không được vượt quá 100MB.',
            'status.required' => 'Trạng thái phát hành không được để trống.',
            'thumbnail.image' => 'Ảnh đại diện phải là hình ảnh hợp lệ.',
            'thumbnail.mimes' => 'Ảnh đại diện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện không vượt quá 5MB.',
        ];
    }

    private function updateMessages(): array
    {
        return [
            'category_id.required' => 'Danh mục pháp âm không được để trống.',
            'category_id.exists' => 'Danh mục pháp âm không tồn tại.',
            'monastic_id.exists' => 'Giảng sư thuyết pháp không tồn tại.',
            'title.required' => 'Tiêu đề pháp âm không được để trống.',
            'title.min' => 'Tiêu đề phải từ 3 ký tự trở lên.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'type.required' => 'Định dạng phương tiện (Type) không được để trống.',
            'media_file.file' => 'Tệp tin đa phương tiện tải lên không hợp lệ.',
            'media_file.mimes' => 'Định dạng tệp tin media hợp lệ: mp3, wav, ogg, m4a, mp4, webm, aac, pdf.',
            'media_file.max' => 'Dung lượng tệp tin media không được vượt quá 100MB.',
            'media_url.string' => 'Đường dẫn tệp tin/media phải là chuỗi ký tự.',
            'status.required' => 'Trạng thái phát hành không được để trống.',
            'thumbnail.image' => 'Ảnh đại diện phải là hình ảnh hợp lệ.',
            'thumbnail.mimes' => 'Ảnh đại diện phải có định dạng: jpeg, jpg, png, webp, gif.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện không vượt quá 5MB.',
        ];
    }

    private function storeFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.';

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

    private function updateFailedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Dữ liệu chỉnh sửa không hợp lệ. Vui lòng kiểm tra lại.';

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

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
