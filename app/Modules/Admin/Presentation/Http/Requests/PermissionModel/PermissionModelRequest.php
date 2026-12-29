<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\PermissionModel;

use App\Models\PermissionModel;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class PermissionModelRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);

        if ($this->input('record_id') === '' || $this->input('record_id') === 0 || $this->input('record_id') === '0') {
            $this->merge(['record_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $modelId = $this->input('model_id');
        $recordId = $this->input('record_id');
        $isActivating = $this->boolean('is_active');
        $existing = $id !== null ? PermissionModel::query()->whereKey($id)->first() : null;

        $modelExistsRule = Rule::exists('models', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $modelId !== (int) $existing->model_id) {
            $modelExistsRule->where('is_active', true);
        }

        $permissionExistsRule = Rule::exists('permissions', 'id')->whereNull('deleted_at');
        if ($isActivating || $existing === null || (int) $this->input('permission_id') !== (int) $existing->permission_id) {
            $permissionExistsRule->where('is_active', true);
        }

        return [
            'model_id' => ['required', 'integer', $modelExistsRule],
            'permission_id' => [
                'required',
                'integer',
                $permissionExistsRule,
                Rule::unique('permission_models', 'permission_id')
                    ->where(static function ($query) use ($modelId, $recordId): void {
                        $query->where('model_id', $modelId)->whereNull('deleted_at');
                        if ($recordId === null) {
                            $query->whereNull('record_id');
                        } else {
                            $query->where('record_id', (int) $recordId);
                        }
                    })
                    ->ignore($id),
            ],
            'record_id' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'model_id.required' => trans('admin.validation.required'),
            'model_id.integer' => trans('admin.validation.integer'),
            'model_id.exists' => trans('admin.validation.exists'),
            'permission_id.required' => trans('admin.validation.required'),
            'permission_id.integer' => trans('admin.validation.integer'),
            'permission_id.exists' => trans('admin.validation.exists'),
            'permission_id.unique' => trans('admin.validation.unique'),
            'record_id.integer' => trans('admin.validation.integer'),
            'record_id.min' => trans('admin.validation.min1', ['min' => 1]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
