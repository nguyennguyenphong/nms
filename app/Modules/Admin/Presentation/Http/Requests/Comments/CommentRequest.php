<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Comments;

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

        $this->merge([
            'commentable_type' => trim((string) $this->input('commentable_type', 'temple_news')),
            'commentable_id' => (int) $this->input('commentable_id', 1),
            'content' => trim((string) $this->input('content', '')),
            'spam_reason' => $this->filled('spam_reason') ? trim((string) $this->input('spam_reason')) : null,
            'user_id' => $this->filled('user_id') ? (int) $this->input('user_id') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'commentable_type' => ['required', 'string', 'max:100'],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'content' => ['required', 'string', 'min:2', 'max:5000'],
            'is_approved' => ['required', 'boolean'],
            'is_pinned' => ['required', 'boolean'],
            'is_spam' => ['required', 'boolean'],
            'spam_reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
