<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleMenus;

use App\Models\TempleMenu;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TempleMenuRequest extends BaseFormRequest
{
    public const VALID_GUARDS = ['admin', 'web', 'api'];

    public const VALID_TARGETS = ['_self', '_blank'];

    public const VALID_VISIBILITIES = ['all', 'auth_only', 'guest_only'];

    public const VALID_TYPES = ['custom', 'category', 'post', 'page'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanInputs(['is_active', 'is_system']);
        $titleVi = trim((string) $this->input('title_vi', $this->input('title', '')));
        $rawSlug = trim((string) $this->input('slug', ''));
        $id = $this->route('id');
        $existing = $id !== null ? TempleMenu::query()->whereKey($id)->first() : null;

        $this->merge([
            'title_vi' => $titleVi,
            'title_en' => trim((string) $this->input('title_en', '')),
            'title_zh' => trim((string) $this->input('title_zh', '')),
            'slug' => $rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($titleVi),
            'link' => $this->filled('link') ? trim((string) $this->input('link')) : null,
            'icon' => $this->filled('icon') ? trim((string) $this->input('icon')) : null,
            'target' => trim((string) $this->input('target', '_self')),
            'parent_id' => $this->filled('parent_id') ? (int) $this->input('parent_id') : null,
            'display_order' => (int) $this->input('display_order', 0),
            'guard_name' => mb_strtolower(trim((string) $this->input('guard_name', 'admin'))),
            'visibility' => mb_strtolower(trim((string) $this->input('visibility', 'all'))),
            'type' => mb_strtolower(trim((string) $this->input('type', 'custom'))),
            'reference_id' => $this->filled('reference_id') ? (int) $this->input('reference_id') : null,
            'is_system' => $existing !== null && (bool) $existing->is_system ? true : $this->boolean('is_system', false),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title_vi' => ['required', 'string', 'min:1', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_zh' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'target' => ['required', 'string', Rule::in(self::VALID_TARGETS)],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('temple_menus', 'id')->whereNull('deleted_at'),
                ...($id !== null ? [Rule::notIn([$id])] : []),
            ],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'guard_name' => ['required', 'string', Rule::in(self::VALID_GUARDS)],
            'visibility' => ['required', 'string', Rule::in(self::VALID_VISIBILITIES)],
            'type' => ['required', 'string', Rule::in(self::VALID_TYPES)],
            'reference_id' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
            'is_system' => ['required', 'boolean'],
        ];
    }
}
