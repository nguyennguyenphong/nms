<?php

namespace App\Modules\Admin\Presentation\Http\Requests\Monastic;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class MonasticRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['is_deceased', 'is_current', 'is_published', 'remove_avatar'] as $field) {
            if ($this->exists($field)) {
                $this->merge([$field => $this->normalizeBooleanInput($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        $userIdRules = ['nullable', 'integer', 'exists:users,id'];
        if ($this->route()?->getActionMethod() === 'update') {
            $userIdRules[] = Rule::unique('monastics', 'user_id')
                ->ignore((string) $this->route('id'), 'id');
        } else {
            $userIdRules[] = Rule::unique('monastics', 'user_id');
        }

        return [
            'user_id' => $userIdRules,
            'dharma_name' => 'required|string|max:100|min:2',
            'full_name' => 'nullable|string|max:255',
            'han_nom_name' => 'nullable|string|max:150',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'gender' => 'required|string|in:male,female',
            'role_at_temple' => 'nullable|string|max:150',
            'rank_title' => 'nullable|string|max:150',
            'education_level' => 'nullable|string|max:500',
            'ordination_date' => 'nullable|date|before_or_equal:today',
            'precept_date' => 'nullable|date|before_or_equal:today|after_or_equal:ordination_date',
            'is_deceased' => 'nullable|boolean',
            'date_of_death' => 'nullable|integer|min:1|max:'.date('Y'),
            'biography' => 'nullable|string|max:65535',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_current' => 'required|boolean',
            'is_published' => 'required|boolean',
            'remove_avatar' => 'nullable|boolean',
            'display_order' => 'required|integer|min:1',
            'version' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'dharma_name.required' => 'Vui lòng nhập pháp danh tăng ni.',
            'dharma_name.min' => 'Pháp danh tăng ni quá ngắn.',
            'han_nom_name.max' => 'Tên Hán-Nôm không được vượt quá 150 ký tự.',
            'lineage_sect.max' => 'Tông phong / Tông phái không được vượt quá 150 ký tự.',
            'teacher_name.max' => 'Tên Bổn sư / Thầy truyền thừa không được vượt quá 255 ký tự.',
            'gender.required' => 'Vui lòng chọn giới tính (Tăng/Ni).',
            'user_id.unique' => 'Tài khoản này đã được liên kết với một hồ sơ tăng ni khác.',
            'education_level.max' => 'Trình độ học vấn không được vượt quá 500 ký tự.',
            'ordination_date.before_or_equal' => 'Ngày xuất gia không được nằm trong tương lai.',
            'precept_date.before_or_equal' => 'Ngày thọ đại giới không được nằm trong tương lai.',
            'precept_date.after_or_equal' => 'Ngày thọ đại giới phải sau hoặc trùng ngày xuất gia.',
            'is_deceased.boolean' => 'Trạng thái viên tịch không hợp lệ.',
            'date_of_death.integer' => 'Năm viên tịch phải là số nguyên.',
            'date_of_death.min' => 'Năm viên tịch không hợp lệ.',
            'date_of_death.max' => 'Năm viên tịch không được lớn hơn năm hiện tại.',
            'avatar.image' => 'Ảnh đại diện phải là một tệp hình ảnh hợp lệ.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, PNG hoặc WebP.',
            'avatar.max' => 'Dung lượng ảnh đại diện không được vượt quá 2 MB.',
            'display_order.required' => 'Vui lòng chọn thứ tự hiển thị.',
            'display_order.min' => 'Thứ tự hiển thị phải từ 1 trở lên.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errorArray = $validator->errors()->all();
        $message = count($errorArray) > 0 ? $errorArray[0] : 'Đã có lỗi xảy ra, vui lòng kiểm tra lại dữ liệu.';

        throw new HttpResponseException(
            redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('toast', [
                    'type' => 'error',
                    'message' => $message,
                ])
        );
    }
}
