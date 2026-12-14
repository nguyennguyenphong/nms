<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\Like;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class LikeRequest extends BaseFormRequest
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
            'likeable_type' => 'nullable|string',
            'likeable_id' => 'nullable|integer',
            'user_id' => 'nullable|integer',
            'reaction_type' => 'nullable|string',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'likeable_type.required' => 'Trường Likeable Type không được để trống.',
            'likeable_type.string' => 'Trường Likeable Type phải là chuỗi ký tự.',
            'likeable_id.required' => 'Trường Likeable Id không được để trống.',
            'likeable_id.integer' => 'Trường Likeable Id phải là số nguyên.',
            'user_id.required' => 'Trường User Id không được để trống.',
            'user_id.integer' => 'Trường User Id phải là số nguyên.',
            'reaction_type.required' => 'Trường Reaction Type không được để trống.',
            'reaction_type.string' => 'Trường Reaction Type phải là chuỗi ký tự.',
        ];
    }
}
