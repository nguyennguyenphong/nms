<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Comment;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class CommentRequest extends BaseFormRequest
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
            'commentable_type' => 'nullable|string',
            'commentable_id' => 'nullable|integer',
            'user_id' => 'nullable|integer',
            'parent_id' => 'nullable|integer',
            'content' => 'nullable|string',
            'is_approved' => 'nullable|integer',
            'approved_by' => 'nullable|integer',
            'approved_at' => 'nullable|string',
            'is_pinned' => 'nullable|integer',
            'is_spam' => 'nullable|integer',
            'spam_reason' => 'nullable|string',
            'like_count' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'commentable_type.required' => 'Trường Commentable Type không được để trống.',
            'commentable_type.string' => 'Trường Commentable Type phải là chuỗi ký tự.',
            'commentable_id.required' => 'Trường Commentable Id không được để trống.',
            'commentable_id.integer' => 'Trường Commentable Id phải là số nguyên.',
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'parent_id.required' => 'Trường Parent Id không được để trống.',
            'parent_id.integer' => 'Trường Parent Id phải là số nguyên.',
            'content.required' => 'Trường Content không được để trống.',
            'content.string' => 'Trường Content phải là chuỗi ký tự.',
            'is_approved.required' => 'Trường Is Approved không được để trống.',
            'is_approved.integer' => 'Trường Is Approved phải là số nguyên.',
            'approved_by.required' => 'Trường Approved By không được để trống.',
            'approved_by.integer' => 'Trường Approved By phải là số nguyên.',
            'approved_at.required' => 'Trường Approved At không được để trống.',
            'approved_at.string' => 'Trường Approved At phải là chuỗi ký tự.',
            'is_pinned.required' => 'Trường Is Pinned không được để trống.',
            'is_pinned.integer' => 'Trường Is Pinned phải là số nguyên.',
            'is_spam.required' => 'Trường Is Spam không được để trống.',
            'is_spam.integer' => 'Trường Is Spam phải là số nguyên.',
            'spam_reason.required' => 'Trường Spam Reason không được để trống.',
            'spam_reason.string' => 'Trường Spam Reason phải là chuỗi ký tự.',
            'like_count.required' => 'Trường Like Count không được để trống.',
            'like_count.integer' => 'Trường Like Count phải là số nguyên.',
        ];
    }
}
