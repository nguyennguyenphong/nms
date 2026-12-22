<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleAchievements;

use App\Models\TempleAchievement;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TempleAchievementRequest extends BaseFormRequest
{
    private const IMAGE_MIMES = 'jpeg,jpg,png,webp,gif';

    private const MAX_IMAGE_KB = 5120;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active', 'remove_image']);
        $name = trim((string) $this->input('achievement_name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));

        $merged = [
            'achievement_name' => $name,
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null,
            'achievement_icon' => $this->filled('achievement_icon') ? trim((string) $this->input('achievement_icon')) : null,
            'achievement_icon_color' => $this->filled('achievement_icon_color') ? trim((string) $this->input('achievement_icon_color')) : '#228be6',
            'display_order' => (int) $this->input('display_order', 0),
        ];

        if (! $this->hasFile('achievement_image')) {
            $merged['achievement_image'] = $this->filled('achievement_image')
                ? trim((string) $this->input('achievement_image'))
                : null;
        }

        $this->merge($merged);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'achievement_name' => ['required', 'string', 'min:5', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_achievements', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'achievement_image' => $this->hasFile('achievement_image')
                ? 'file|image|mimes:'.self::IMAGE_MIMES.'|max:'.self::MAX_IMAGE_KB
                : 'nullable|string|max:255',
            'remove_image' => ['nullable', 'boolean'],
            'achievement_icon' => ['nullable', 'string', 'max:100'],
            'achievement_icon_color' => ['nullable', 'string', 'max:10', 'regex:/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateImageUrl($validator);
            $this->validateUniqueAchievementName($validator);
            $this->validateTrashedSlugConflict($validator);
        });
    }

    private function validateImageUrl(Validator $validator): void
    {
        if ($this->hasFile('achievement_image')) {
            return;
        }

        $image = ltrim((string) $this->input('achievement_image', ''));

        if ($image !== '' && preg_match('/^(javascript|data|vbscript):/i', $image) === 1) {
            $validator->errors()->add('achievement_image', trans('admin.templeAchievements.unsafeImageUrl'));
        }
    }

    private function validateUniqueAchievementName(Validator $validator): void
    {
        $name = trim((string) $this->input('achievement_name', ''));

        if ($name === '') {
            return;
        }

        $id = $this->route('id');
        $query = TempleAchievement::query()
            ->whereRaw('LOWER(achievement_name) = ?', [mb_strtolower($name)]);

        if ($id !== null) {
            $query->where('id', '!=', (int) $id);
        }

        if ($query->exists()) {
            $validator->errors()->add('achievement_name', trans('admin.validation.unique'));
        }
    }

    private function validateTrashedSlugConflict(Validator $validator): void
    {
        $id = $this->route('id');
        $slug = trim((string) $this->input('slug', ''));

        if ($id === null || $slug === '') {
            return;
        }

        $trashedConflict = TempleAchievement::withTrashed()
            ->where('slug', $slug)
            ->where('id', '!=', (int) $id)
            ->whereNotNull('deleted_at')
            ->exists();

        if ($trashedConflict) {
            $validator->errors()->add('slug', trans('admin.validation.unique'));
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'achievement_name.required' => trans('admin.validation.required'),
            'achievement_name.string' => trans('admin.validation.string'),
            'achievement_name.min' => trans('admin.validation.min5', ['min' => 5]),
            'achievement_name.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.regex' => trans('admin.templeAchievements.slugFormat'),
            'slug.unique' => trans('admin.validation.unique'),
            'achievement_image.image' => trans('admin.validation.image'),
            'achievement_image.mimes' => trans('admin.validation.mimes', ['mimes' => 'jpeg, jpg, png, webp, gif']),
            'achievement_image.max' => $this->hasFile('achievement_image')
                ? trans('admin.validation.max5120', ['max' => self::MAX_IMAGE_KB])
                : trans('admin.validation.max255', ['max' => 255]),
            'achievement_icon.max' => trans('admin.validation.max100', ['max' => 100]),
            'achievement_icon_color.max' => trans('admin.templeAchievements.colorFormat'),
            'achievement_icon_color.regex' => trans('admin.templeAchievements.colorFormat'),
            'display_order.required' => trans('admin.validation.required'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min0', ['min' => 0]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
        ];
    }
}
