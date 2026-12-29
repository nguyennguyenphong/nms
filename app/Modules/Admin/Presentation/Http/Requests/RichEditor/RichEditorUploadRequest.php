<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\RichEditor;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class RichEditorUploadRequest extends BaseFormRequest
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

        $audioMaxKb = (int) config('media.audio.max_size', 30720);
        $videoMaxKb = (int) config('media.video.max_size', 102400);
        $documentMaxKb = (int) config('media.document.max_size', 20480);
        $imageMaxKb = (int) config('media.image.max_size', 10240);

        $imageMimes = implode(',', (array) config('media.image.mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $documentMimes = implode(',', (array) config('media.document.mimes', ['pdf', 'doc', 'docx']));

        $fileRules = match ($kind) {
            'audio' => [
                'required',
                'file',
                'max:'.$audioMaxKb,
                'mimetypes:'.implode(',', (array) config('media.audio.mime_types', ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/mp4', 'audio/aac', 'audio/webm'])),
            ],
            'video' => [
                'required',
                'file',
                'max:'.$videoMaxKb,
                'mimetypes:'.implode(',', (array) config('media.video.mime_types', ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'])),
            ],
            'attachment' => [
                'required',
                'file',
                'max:'.$documentMaxKb,
                'mimes:'.$documentMimes,
            ],
            default => [
                'required',
                'file',
                'image',
                'max:'.$imageMaxKb,
                'mimes:'.$imageMimes,
            ],
        };

        return [
            'file' => $fileRules,
            'kind' => ['nullable', 'string', 'in:image,audio,video,attachment'],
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
