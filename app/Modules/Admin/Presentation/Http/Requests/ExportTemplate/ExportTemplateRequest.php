<?php

namespace App\Modules\Admin\Presentation\Http\Requests\ExportTemplate;

use App\Modules\Admin\Domain\Enums\ExportTemplateOrientation;
use App\Modules\Admin\Domain\Enums\ExportTemplateType;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class ExportTemplateRequest extends BaseFormRequest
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
            'name.required' => 'Tên mẫu thiết kế không được để trống.',
            'slug.required' => 'Đường dẫn tĩnh không được để trống.',
            'slug.unique' => 'Đường dẫn tĩnh đã được sử dụng.',
            'type.required' => 'Loại mẫu cấy ghép không được để trống.',
            'type.in' => 'Loại mẫu cấy ghép không hợp lệ.',
            'html_content.required' => 'Nội dung HTML không được để trống.',
            'orientation.required' => 'Chiều trang giấy không được để trống.',
            'orientation.in' => 'Chiều trang giấy không hợp lệ.',
            'paper_size.required' => 'Kích thước trang không được để trống.',
            'is_active.required' => 'Trạng thái hoạt động không được để trống.',
        ];
    }

    private function storeRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'model_id' => 'nullable|exists:models,id',
            'slug' => 'nullable|string|max:255|unique:export_templates,slug',
            'type' => ['required', Rule::enum(ExportTemplateType::class)],
            'description' => 'nullable|string',
            'html_content' => 'required|string',
            'css_content' => 'nullable|string',
            'variables' => 'nullable',
            'orientation' => ['required', Rule::enum(ExportTemplateOrientation::class)],
            'paper_size' => 'required|string|max:50',
            'is_active' => 'required|integer|in:0,1',
        ];
    }

    private function updateRules(): array
    {
        $code = $this->route('code');

        return [
            'name' => 'required|string|max:255',
            'model_id' => 'nullable|exists:models,id',
            'slug' => 'nullable|string|max:255|unique:export_templates,slug,'.$code.',code',
            'type' => ['required', Rule::enum(ExportTemplateType::class)],
            'description' => 'nullable|string',
            'html_content' => 'required|string',
            'css_content' => 'nullable|string',
            'variables' => 'nullable',
            'orientation' => ['required', Rule::enum(ExportTemplateOrientation::class)],
            'paper_size' => 'required|string|max:50',
            'is_active' => 'required|integer|in:0,1',
        ];
    }

    private function isUpdateRequest(): bool
    {
        return $this->route()?->getActionMethod() === 'update';
    }
}
