<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleMedia;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleMediaRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_public', 'is_optimized']);
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'folder_id' => 'nullable|integer',
            'disk' => 'nullable|string',
            'path' => 'nullable|string',
            'url' => 'nullable|string',
            'thumbnail_url' => 'nullable|string',
            'file_name' => 'nullable|string',
            'original_name' => 'nullable|string',
            'mime_type' => 'nullable|string',
            'extension' => 'nullable|string',
            'size' => 'nullable|integer',
            'width' => 'nullable|integer',
            'height' => 'nullable|integer',
            'duration' => 'nullable|integer',
            'alt_text' => 'nullable|string',
            'title' => 'nullable|string',
            'caption' => 'nullable|string',
            'conversions' => 'nullable|array',
            'is_public' => 'nullable|boolean',
            'is_optimized' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'folder_id.required' => 'Trường Folder Id không được để trống.',
            'folder_id.integer' => 'Trường Folder Id phải là số nguyên.',
            'disk.required' => 'Trường Disk không được để trống.',
            'disk.string' => 'Trường Disk phải là chuỗi ký tự.',
            'path.required' => 'Trường Path không được để trống.',
            'path.string' => 'Trường Path phải là chuỗi ký tự.',
            'url.required' => 'Trường Url không được để trống.',
            'url.string' => 'Trường Url phải là chuỗi ký tự.',
            'thumbnail_url.required' => 'Trường Thumbnail Url không được để trống.',
            'thumbnail_url.string' => 'Trường Thumbnail Url phải là chuỗi ký tự.',
            'file_name.required' => 'Trường File Name không được để trống.',
            'file_name.string' => 'Trường File Name phải là chuỗi ký tự.',
            'original_name.required' => 'Trường Original Name không được để trống.',
            'original_name.string' => 'Trường Original Name phải là chuỗi ký tự.',
            'mime_type.required' => 'Trường Mime Type không được để trống.',
            'mime_type.string' => 'Trường Mime Type phải là chuỗi ký tự.',
            'extension.required' => 'Trường Extension không được để trống.',
            'extension.string' => 'Trường Extension phải là chuỗi ký tự.',
            'size.required' => 'Trường Size không được để trống.',
            'size.integer' => 'Trường Size phải là số nguyên.',
            'width.required' => 'Trường Width không được để trống.',
            'width.integer' => 'Trường Width phải là số nguyên.',
            'height.required' => 'Trường Height không được để trống.',
            'height.integer' => 'Trường Height phải là số nguyên.',
            'duration.required' => 'Trường Duration không được để trống.',
            'duration.integer' => 'Trường Duration phải là số nguyên.',
            'alt_text.required' => 'Trường Alt Text không được để trống.',
            'alt_text.string' => 'Trường Alt Text phải là chuỗi ký tự.',
            'title.required' => 'Trường Title không được để trống.',
            'title.string' => 'Trường Title phải là chuỗi ký tự.',
            'caption.required' => 'Trường Caption không được để trống.',
            'caption.string' => 'Trường Caption phải là chuỗi ký tự.',
            'conversions.required' => 'Trường Conversions không được để trống.',
            'conversions.string' => 'Trường Conversions phải là chuỗi ký tự.',
            'is_public.required' => 'Trường Is Public không được để trống.',
            'is_public.boolean' => 'Trường Is Public phải là boolean.',
            'is_optimized.required' => 'Trường Is Optimized không được để trống.',
            'is_optimized.boolean' => 'Trường Is Optimized phải là boolean.',
        ];
    }
}
