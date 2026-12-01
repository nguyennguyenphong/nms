<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Retreat;

use App\Modules\Admin\Domain\Enums\RetreatStatus;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RetreatRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = trim((string) $this->input('slug'));
            $this->merge([
                'slug' => $slug !== '' ? Str::slug($slug) : null,
            ]);
        }

        foreach (['remove_thumbnail', 'remove_banner', 'remove_avatar'] as $field) {
            if ($this->exists($field)) {
                $this->merge([$field => $this->normalizeBooleanInput($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        return $this->isUpdateRequest()
            ? $this->updateRules()
            : $this->storeRules();
    }

    public function messages(): array
    {
        return [
            'retreat_category_id.required' => 'Vui lòng chọn danh mục khóa tu.',
            'retreat_category_id.exists' => 'Danh mục khóa tu không tồn tại.',
            'retreat_name.required' => 'Tên khóa tu không được để trống.',
            'retreat_name.min' => 'Tên khóa tu phải từ 3 ký tự trở lên.',
            'slug.string' => 'Đường dẫn tĩnh phải là chuỗi ký tự.',
            'slug.max' => 'Đường dẫn tĩnh không được quá 255 ký tự.',
            'content.required' => 'Nội dung chi tiết khóa tu không được để trống.',
            'start_time.required' => 'Vui lòng chọn thời gian bắt đầu.',
            'end_time.required' => 'Vui lòng chọn thời gian kết thúc.',
            'end_time.after_or_equal' => 'Thời gian kết thúc phải lớn hơn hoặc bằng thời gian bắt đầu.',
            'fee_amount.required' => 'Chi phí khóa tu không được để trống (nhập 0 nếu miễn phí).',
            'status.required' => 'Trạng thái hoạt động không được để trống.',
        ];
    }

    private function storeRules(): array
    {
        return [
            'retreat_category_id' => 'required|integer|exists:retreat_categories,id',
            'retreat_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'max_participants' => 'nullable|integer|min:0',
            'current_participants' => 'nullable|integer|min:0',
            'fee_amount' => 'required|numeric|min:0',
            'status' => ['required', Rule::enum(RetreatStatus::class)],
            'thumbnail' => 'nullable',
            'banner' => 'nullable',
            'avatar' => 'nullable',
        ];
    }

    private function updateRules(): array
    {
        return [
            'retreat_category_id' => 'required|integer|exists:retreat_categories,id',
            'retreat_name' => 'required|string|min:3|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'max_participants' => 'nullable|integer|min:0',
            'current_participants' => 'nullable|integer|min:0',
            'fee_amount' => 'required|numeric|min:0',
            'status' => ['required', Rule::enum(RetreatStatus::class)],
            'thumbnail' => 'nullable',
            'banner' => 'nullable',
            'avatar' => 'nullable',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_banner' => 'nullable|boolean',
            'remove_avatar' => 'nullable|boolean',
            'version' => 'nullable|integer',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
