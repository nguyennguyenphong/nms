<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleTags;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
                'max:120',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_tags', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
        ];
    }
}
