<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAchievement;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;

class TempleAchievementRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'achievement_name' => 'nullable|string',
            'achievement_image' => 'nullable|string',
            'achievement_icon' => 'nullable|string',
            'achievement_icon_color' => 'nullable|string',
            'is_active' => 'nullable|integer',
            'display_order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'achievement_name.required' => 'Trường Achievement Name không được để trống.',
            'achievement_name.string' => 'Trường Achievement Name phải là chuỗi ký tự.',
            'achievement_image.required' => 'Trường Achievement Image không được để trống.',
            'achievement_image.string' => 'Trường Achievement Image phải là chuỗi ký tự.',
            'achievement_icon.required' => 'Trường Achievement Icon không được để trống.',
            'achievement_icon.string' => 'Trường Achievement Icon phải là chuỗi ký tự.',
            'achievement_icon_color.required' => 'Trường Achievement Icon Color không được để trống.',
            'achievement_icon_color.string' => 'Trường Achievement Icon Color phải là chuỗi ký tự.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.integer' => 'Trường Is Active phải là số nguyên.',
            'display_order.required' => 'Trường Display Order không được để trống.',
            'display_order.integer' => 'Trường Display Order phải là số nguyên.',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
