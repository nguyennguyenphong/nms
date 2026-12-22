<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleTags;

use App\Models\TempleTag;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TempleTagRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'name' => $name,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($name),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'name' => ['required', 'string', 'min:1', 'max:100'],
            'slug' => [
                'required',
                'string',
                'min:1',
                'max:100',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_tags', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $id = $this->route('id');
            $name = trim((string) $this->input('name', ''));
            $slug = trim((string) $this->input('slug', ''));

            if ($name !== '') {
                $nameExists = TempleTag::query()
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                    ->when($id !== null, static fn ($q) => $q->where('id', '!=', (int) $id))
                    ->exists();

                if ($nameExists) {
                    $validator->errors()->add('name', trans('admin.validation.unique'));
                }
            }

            if ($id !== null && $slug !== '') {
                $trashedConflict = TempleTag::withTrashed()
                    ->where('slug', $slug)
                    ->where('id', '!=', (int) $id)
                    ->whereNotNull('deleted_at')
                    ->exists();

                if ($trashedConflict) {
                    $validator->errors()->add('slug', trans('admin.validation.unique'));
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => trans('admin.validation.required'),
            'name.string' => trans('admin.validation.string'),
            'name.max' => trans('admin.validation.max100', ['max' => 100]),
            'slug.required' => trans('admin.validation.required'),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max100', ['max' => 100]),
            'slug.regex' => trans('admin.templeTags.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
        ];
    }
}
