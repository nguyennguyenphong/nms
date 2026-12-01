<?php

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAbbot;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TempleAbbotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
            'dharma_name.required' => 'Vui lòng nhập pháp danh trụ trì.',
            'dharma_name.string' => 'Pháp danh trụ trì phải là một chuỗi.',
            'dharma_name.max' => 'Pháp danh trụ trì không được quá 255 ký tự.',
            'dharma_name.min' => 'Pháp danh trụ trì phải lớn hơn 2 ký tự.',
            'han_nom_name.max' => 'Tên Hán-Nôm không được quá 150 ký tự.',
            'full_name.required' => 'Vui lòng nhập họ và tên trụ trì.',
            'full_name.string' => 'Họ và tên trụ trì phải là một chuỗi.',
            'full_name.max' => 'Họ và tên trụ trì không được quá 255 ký tự.',
            'full_name.min' => 'Họ và tên trụ trì phải lớn hơn 2 ký tự.',
            'date_of_birth.required' => 'Vui lòng nhập năm sinh.',
            'date_of_birth.integer' => 'Năm sinh phải là một số nguyên.',
            'date_of_birth.min' => 'Năm sinh phải từ 1800 trở lên.',
            'date_of_birth.max' => 'Năm sinh không quá '.now()->year,
            'home_town.string' => 'Quê quán phải là một chuỗi.',
            'home_town.max' => 'Quê quán không được quá 255 ký tự.',
            'ordination_year.integer' => 'Năm xuất gia phải là một số nguyên.',
            'ordination_year.min' => 'Năm xuất gia phải từ 1800 trở lên.',
            'ordination_year.max' => 'Năm xuất gia không quá '.now()->year,
            'date_of_death.integer' => 'Năm viên tịch phải là một số nguyên.',
            'date_of_death.min' => 'Năm viên tịch phải từ 1800 trở lên.',
            'date_of_death.max' => 'Năm viên tịch không quá '.now()->year,
            'tenure_start_year.integer' => 'Năm bắt đầu nhiệm kỳ phải là số nguyên.',
            'tenure_end_year.integer' => 'Năm kết thúc nhiệm kỳ phải là số nguyên.',
            'monastic_id.exists' => 'Tăng chúng được chọn không tồn tại trong hệ thống.',
            'status.in' => 'Trạng thái phải là 0 hoặc 1.',
            'is_published.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'avatar.image' => 'Avatar phải là hình ảnh.',
            'avatar.mimes' => 'Avatar phải là jpeg, png, jpg.',
            'avatar.max' => 'Avatar dung lượng tối đa 2MB.',
            'display_order.min' => 'Sắp xếp phải lớn hơn 0.',
            'display_order.max' => 'Sắp xếp phải nhỏ hơn 9999.',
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

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $birth = (int) $this->date_of_birth;
            $ordination = $this->ordination_year ? (int) $this->ordination_year : null;
            $death = $this->date_of_death ? (int) $this->date_of_death : null;
            $tenureStart = $this->tenure_start_year ? (int) $this->tenure_start_year : null;
            $tenureEnd = $this->tenure_end_year ? (int) $this->tenure_end_year : null;

            if ($ordination !== null && $birth >= $ordination) {
                $validator->errors()->add(
                    'ordination_year',
                    'Năm thọ giới (xuất gia) phải lớn hơn năm sinh.'
                );
            }

            if ($death !== null) {
                if ($birth >= $death) {
                    $validator->errors()->add(
                        'date_of_death',
                        'Năm viên tịch phải lớn hơn năm sinh.'
                    );
                }

                if ($ordination !== null && $ordination >= $death) {
                    $validator->errors()->add(
                        'date_of_death',
                        'Năm viên tịch phải lớn hơn năm thọ giới (xuất gia).'
                    );
                }
            }

            if ($tenureStart !== null && $tenureStart < $birth) {
                $validator->errors()->add(
                    'tenure_start_year',
                    'Năm bắt đầu nhiệm kỳ không thể nhỏ hơn năm sinh.'
                );
            }

            if ($tenureStart !== null && $tenureEnd !== null && $tenureEnd < $tenureStart) {
                $validator->errors()->add(
                    'tenure_end_year',
                    'Năm kết thúc nhiệm kỳ không thể nhỏ hơn năm bắt đầu nhiệm kỳ.'
                );
            }
        });
    }

    private function storeRules(): array
    {
        return [
            'dharma_name' => 'required|string|max:255|min:2',
            'han_nom_name' => 'nullable|string|max:150',
            'full_name' => 'required|string|max:255|min:2',
            'date_of_birth' => [
                'required',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'home_town' => 'nullable|string|max:255',
            'ordination_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'date_of_death' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'tenure' => 'nullable|string|max:255',
            'tenure_start_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'tenure_end_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'is_current' => 'nullable|integer|in:0,1',
            'achievements' => 'nullable|string',
            'note' => 'nullable|string|max:2000',
            'education' => 'nullable|string|max:255',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'status' => 'nullable|integer|in:1,0',
            'is_published' => 'required|integer|in:1,0',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order' => 'nullable|integer|min:1|max:9998',
        ];
    }

    private function updateRules(): array
    {
        return [
            'dharma_name' => 'required|string|max:255|min:2',
            'han_nom_name' => 'nullable|string|max:150',
            'full_name' => 'required|string|max:255|min:2',
            'date_of_birth' => [
                'required',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'home_town' => 'nullable|string|max:255',
            'ordination_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'date_of_death' => [
                'nullable',
                'integer',
                'min:1800',
                'max:'.now()->year,
            ],
            'tenure' => 'nullable|string|max:255',
            'tenure_start_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'tenure_end_year' => 'nullable|integer|min:1800|max:'.now()->year,
            'is_current' => 'nullable|integer|in:0,1',
            'achievements' => 'nullable|string',
            'note' => 'nullable|string|max:2000',
            'education' => 'nullable|string|max:255',
            'lineage_sect' => 'nullable|string|max:150',
            'teacher_name' => 'nullable|string|max:255',
            'monastic_id' => 'nullable|integer|exists:monastics,id',
            'status' => 'nullable|integer|in:1,0',
            'is_published' => 'required|integer|in:1,0',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order' => 'nullable|integer|min:1|max:9998',
            'version' => 'required|integer|min:1',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
