<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\ContentSetting;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class ContentSettingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs([
            'is_public',
            'is_featured',
            'is_breaking',
            'is_repeated',
            'allow_comment',
            'allow_share',
            'allow_download',
            'allow_print',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'content_type' => 'nullable|string',
            'content_id' => 'nullable|integer',
            'status' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_public' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
            'is_repeated' => 'nullable|boolean',
            'allow_comment' => 'nullable|boolean',
            'allow_share' => 'nullable|boolean',
            'allow_download' => 'nullable|boolean',
            'allow_print' => 'nullable|boolean',
            'notification_method' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'slug' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'content_type.required' => 'Trường Content Type không được để trống.',
            'content_type.string' => 'Trường Content Type phải là chuỗi ký tự.',
            'content_id.required' => 'Trường Content Id không được để trống.',
            'content_id.integer' => 'Trường Content Id phải là số nguyên.',
            'status.required' => 'Trường Status không được để trống.',
            'status.string' => 'Trường Status phải là chuỗi ký tự.',
            'sort_order.required' => 'Trường Sort Order không được để trống.',
            'sort_order.integer' => 'Trường Sort Order phải là số nguyên.',
            'is_public.required' => 'Trường Is Public không được để trống.',
            'is_public.boolean' => 'Trường Is Public không hợp lệ.',
            'is_breaking.required' => 'Trường Is Breaking không được để trống.',
            'is_breaking.integer' => 'Trường Is Breaking phải là số nguyên.',
            'is_repeated.required' => 'Trường Is Repeated không được để trống.',
            'is_repeated.integer' => 'Trường Is Repeated phải là số nguyên.',
            'allow_comment.required' => 'Trường Allow Comment không được để trống.',
            'allow_comment.integer' => 'Trường Allow Comment phải là số nguyên.',
            'allow_share.required' => 'Trường Allow Share không được để trống.',
            'allow_share.integer' => 'Trường Allow Share phải là số nguyên.',
            'allow_download.required' => 'Trường Allow Download không được để trống.',
            'allow_download.integer' => 'Trường Allow Download phải là số nguyên.',
            'allow_print.required' => 'Trường Allow Print không được để trống.',
            'allow_print.integer' => 'Trường Allow Print phải là số nguyên.',
            'notification_method.required' => 'Trường Notification Method không được để trống.',
            'notification_method.string' => 'Trường Notification Method phải là chuỗi ký tự.',
            'meta_title.required' => 'Trường Meta Title không được để trống.',
            'meta_title.string' => 'Trường Meta Title phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
            'meta_description.required' => 'Trường Meta Description không được để trống.',
            'meta_description.string' => 'Trường Meta Description phải là chuỗi ký tự.',
        ];
    }
}
