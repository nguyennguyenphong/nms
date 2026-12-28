<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Comments;

use App\Modules\Admin\Domain\Enums\CommentTargetType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class CommentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_approved', 'is_pinned', 'is_spam']);

        $isSpam = (bool) $this->input('is_spam', false);

        $this->merge([
            'commentable_type' => mb_strtolower(trim((string) $this->input('commentable_type', CommentTargetType::TempleNews->value))),
            'commentable_id' => (int) $this->input('commentable_id', 1),
            'parent_id' => $this->filled('parent_id') ? (int) $this->input('parent_id') : null,
            'content' => trim(strip_tags((string) $this->input('content', ''))),
            'is_approved' => $isSpam ? false : (bool) $this->input('is_approved', false),
            'spam_reason' => $this->filled('spam_reason') ? trim(strip_tags((string) $this->input('spam_reason'))) : null,
            'user_id' => $this->filled('user_id') ? (int) $this->input('user_id') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'commentable_type' => ['required', 'string', Rule::enum(CommentTargetType::class)],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'parent_id' => ['nullable', 'integer', Rule::exists('comments', 'id')->whereNull('deleted_at')],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'content' => ['required', 'string', 'min:2', 'max:5000'],
            'is_approved' => ['required', 'boolean'],
            'is_pinned' => ['required', 'boolean'],
            'is_spam' => ['required', 'boolean'],
            'spam_reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}
