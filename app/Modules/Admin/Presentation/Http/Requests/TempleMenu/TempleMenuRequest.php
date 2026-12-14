<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleMenu;

use App\Modules\Admin\Domain\Enums\TempleMenuGuard;
use App\Modules\Admin\Domain\Enums\TempleMenuType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class TempleMenuRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $title = $this->input('title');
        if (is_string($title)) {
            $this->merge(['title' => ['vi' => $title]]);
        }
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
            'title' => 'required|array',
            'title.*' => 'string',
            'slug' => 'nullable|string',
            'link' => 'nullable|string',
            'icon' => 'nullable|string',
            'target' => 'nullable|string',
            'parent_id' => 'nullable|integer',
            'display_order' => 'nullable|integer',
            'depth' => 'nullable|integer',
            'guard_name' => ['nullable', Rule::enum(TempleMenuGuard::class)],
            'visibility' => 'nullable|string',
            'type' => ['nullable', Rule::enum(TempleMenuType::class)],
            'reference_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'is_system' => 'nullable|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Trường Title không được để trống.',
            'title.*.string' => 'Mỗi tên menu phải là chuỗi ký tự.',
            'slug.required' => 'Trường Slug không được để trống.',
            'slug.string' => 'Trường Slug phải là chuỗi ký tự.',
            'link.required' => 'Trường Link không được để trống.',
            'link.string' => 'Trường Link phải là chuỗi ký tự.',
            'icon.required' => 'Trường Icon không được để trống.',
            'icon.string' => 'Trường Icon phải là chuỗi ký tự.',
            'target.required' => 'Trường Target không được để trống.',
            'target.string' => 'Trường Target phải là chuỗi ký tự.',
            'parent_id.required' => 'Trường Parent Id không được để trống.',
            'parent_id.integer' => 'Trường Parent Id phải là số nguyên.',
            'display_order.required' => 'Trường Display Order không được để trống.',
            'display_order.integer' => 'Trường Display Order phải là số nguyên.',
            'depth.required' => 'Trường Depth không được để trống.',
            'depth.integer' => 'Trường Depth phải là số nguyên.',
            'guard_name.required' => 'Trường Guard Name không được để trống.',
            'guard_name.string' => 'Trường Guard Name phải là chuỗi ký tự.',
            'visibility.required' => 'Trường Visibility không được để trống.',
            'visibility.string' => 'Trường Visibility phải là chuỗi ký tự.',
            'type.required' => 'Trường Type không được để trống.',
            'type.string' => 'Trường Type phải là chuỗi ký tự.',
            'reference_id.required' => 'Trường Reference Id không được để trống.',
            'reference_id.integer' => 'Trường Reference Id phải là số nguyên.',
            'is_active.required' => 'Trường Is Active không được để trống.',
            'is_active.boolean' => 'Trường Is Active không hợp lệ.',
            'is_system.required' => 'Trường Is System không được để trống.',
            'is_system.boolean' => 'Trường Is System không hợp lệ.',
        ];
    }
}
