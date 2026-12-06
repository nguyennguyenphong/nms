<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RichEditor;

use Illuminate\Foundation\Http\FormRequest;

class RichEditorUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null || $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kind = (string) $this->input('kind', 'image');

        $fileRules = match ($kind) {
            'audio' => [
                'required',
                'file',
                'max:10240',
                'mimetypes:audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/mp4,audio/aac,audio/webm',
            ],
            'attachment' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,txt',
            ],
            default => [
                'required',
                'file',
                'image',
                'max:5120',
                'mimes:jpeg,jpg,png,webp,gif',
            ],
        };

        return [
            'file' => $fileRules,
            'kind' => ['nullable', 'string', 'in:image,audio,attachment'],
            'context' => ['nullable', 'string', 'max:64', 'regex:/^[a-zA-Z0-9_-]+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Vui lòng chọn tệp để tải lên.',
            'file.file' => 'Dữ liệu tải lên phải là một tệp hợp lệ.',
            'file.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'file.max' => 'Dung lượng tệp vượt quá giới hạn cho phép.',
            'file.mimes' => 'Định dạng tệp không được hỗ trợ hoặc không an toàn.',
            'file.mimetypes' => 'Loại tệp không được hỗ trợ.',
            'kind.in' => 'Loại nội dung tải lên không hợp lệ.',
            'context.regex' => 'Ngữ cảnh thư mục chỉ được chứa chữ cái, số, dấu gạch ngang hoặc gạch dưới.',
        ];
    }
}
