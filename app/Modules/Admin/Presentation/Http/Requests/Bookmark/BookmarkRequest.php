<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Bookmark;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class BookmarkRequest extends BaseFormRequest
{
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
            'user_id' => 'nullable|integer',
            'bookmarkable_type' => 'nullable|string',
            'bookmarkable_id' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'bookmarkable_type.required' => 'Trường Bookmarkable Type không được để trống.',
            'bookmarkable_type.string' => 'Trường Bookmarkable Type phải là chuỗi ký tự.',
            'bookmarkable_id.required' => 'Trường Bookmarkable Id không được để trống.',
            'bookmarkable_id.integer' => 'Trường Bookmarkable Id phải là số nguyên.',
        ];
    }
}
