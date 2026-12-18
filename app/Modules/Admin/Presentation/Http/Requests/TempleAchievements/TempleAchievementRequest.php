<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAchievements;

use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleAchievementRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active']);
        $name = trim((string) $this->input('achievement_name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $this->merge([
            'achievement_name' => $name,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($name),
            'achievement_image' => $this->filled('achievement_image') ? trim((string) $this->input('achievement_image')) : null,
            'achievement_icon' => $this->filled('achievement_icon') ? trim((string) $this->input('achievement_icon')) : null,
            'achievement_icon_color' => $this->filled('achievement_icon_color') ? trim((string) $this->input('achievement_icon_color')) : null,
            'display_order' => (int) $this->input('display_order', 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'achievement_name' => ['required', 'string', 'min:2', 'max:255'],
            'slug' => [
                'required',
                'string',
                'min:2',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_achievements', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'achievement_image' => ['nullable', 'string', 'max:500'],
            'achievement_icon' => ['nullable', 'string', 'max:500'],
            'achievement_icon_color' => ['nullable', 'string', 'max:50'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
