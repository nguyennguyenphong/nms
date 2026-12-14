<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleHistoryTimeline;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleHistoryTimelineRequest extends BaseFormRequest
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
            'history_year' => 'nullable|integer',
            'history_timeline_name' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'history_year.required' => 'Trường History Year không được để trống.',
            'history_year.integer' => 'Trường History Year phải là số nguyên.',
            'history_timeline_name.required' => 'Trường History Timeline Name không được để trống.',
            'history_timeline_name.string' => 'Trường History Timeline Name phải là chuỗi ký tự.',
            'description.required' => 'Trường Description không được để trống.',
            'description.string' => 'Trường Description phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active phải là boolean.',
            'display_order.required' => 'Trường Display Order không được để trống.',
            'display_order.integer' => 'Trường Display Order phải là số nguyên.',
        ];
    }
}
