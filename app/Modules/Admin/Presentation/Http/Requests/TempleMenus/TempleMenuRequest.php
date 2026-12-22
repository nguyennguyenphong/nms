<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Requests\TempleMenus;

use App\Models\TempleMenu;
use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Modules\Admin\Presentation\Http\Requests\BaseFormRequest;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
        $titleVi = trim((string) ($this->filled('title_vi') ? $this->input('title_vi') : $this->input('title', '')));
        $rawSlug = trim((string) $this->input('slug', ''));
        $id = $this->route('id');
        $existing = $id !== null ? TempleMenu::query()->whereKey($id)->first() : null;
        $isLockedSystem = $existing !== null && (bool) $existing->is_system;

        $this->merge([
            'title_vi' => $titleVi,
            'title_en' => trim((string) $this->input('title_en', '')),
            'title_zh' => trim((string) $this->input('title_zh', '')),
            'slug' => $isLockedSystem ? (string) $existing->slug : ($rawSlug !== '' ? Str::slug($rawSlug) : Str::slug($titleVi)),
            'link' => $this->filled('link') ? trim((string) $this->input('link')) : null,
            'icon' => $this->filled('icon') ? trim((string) $this->input('icon')) : null,
            'target' => trim((string) $this->input('target', '_self')),
            'parent_id' => $this->filled('parent_id') ? (int) $this->input('parent_id') : null,
            'display_order' => (int) $this->input('display_order', 0),
            'guard_name' => $isLockedSystem ? (string) $existing->guard_name : mb_strtolower(trim((string) $this->input('guard_name', 'admin'))),
            'visibility' => mb_strtolower(trim((string) $this->input('visibility', 'all'))),
            'type' => mb_strtolower(trim((string) $this->input('type', 'custom'))),
            'reference_id' => $this->filled('reference_id') ? (int) $this->input('reference_id') : null,
            'is_system' => $isLockedSystem ? true : $this->boolean('is_system', false),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        $excludedIds = $id !== null
            ? [(int) $id, ...app(TempleMenuService::class)->getDescendantIds((int) $id)]
            : [];

        return [
            'title_vi' => ['required', 'string', 'min:1', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_zh' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'min:1',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('temple_menus', 'slug')->ignore($id)->whereNull('deleted_at'),
            ],
            'link' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
            'target' => ['required', 'string', Rule::in(self::VALID_TARGETS)],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('temple_menus', 'id')->whereNull('deleted_at'),
                ...($excludedIds !== [] ? [Rule::notIn($excludedIds)] : []),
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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $link = (string) $this->input('link', '');
            if ($link !== '' && preg_match('/^(javascript|data|vbscript):/i', ltrim($link)) === 1) {
                $validator->errors()->add('link', trans('admin.templeMenus.unsafeLink'));
            }

            $parentId = $this->input('parent_id');
            if ($parentId !== null) {
                $parentGuard = TempleMenu::query()->whereKey($parentId)->value('guard_name');
                if ($parentGuard !== null && $parentGuard !== $this->input('guard_name')) {
                    $validator->errors()->add('parent_id', trans('admin.templeMenus.guardMismatchParent'));
                }
            }

            $id = $this->route('id');
            if ($id !== null && ! $this->boolean('is_active') && $this->protectsLockoutMenu((int) $id)) {
                $validator->errors()->add('is_active', trans('admin.templeMenus.cannotDisableProtectedMenu'));
            }

            if ($id !== null && $parentId !== null && $this->protectsLockoutMenu((int) $id)) {
                $parentActive = (bool) TempleMenu::query()->whereKey($parentId)->value('is_active');
                if (! $parentActive) {
                    $validator->errors()->add('parent_id', trans('admin.templeMenus.cannotDisableProtectedMenu'));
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
            'title_vi.required' => trans('admin.validation.required'),
            'title_vi.string' => trans('admin.validation.string'),
            'title_vi.max' => trans('admin.validation.max255', ['max' => 255]),
            'title_en.string' => trans('admin.validation.string'),
            'title_en.max' => trans('admin.validation.max255', ['max' => 255]),
            'title_zh.string' => trans('admin.validation.string'),
            'title_zh.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.required' => trans('admin.validation.required'),
            'slug.string' => trans('admin.validation.string'),
            'slug.max' => trans('admin.validation.max255', ['max' => 255]),
            'slug.unique' => trans('admin.validation.unique'),
            'link.string' => trans('admin.validation.string'),
            'link.max' => trans('admin.validation.max255', ['max' => 255]),
            'icon.string' => trans('admin.validation.string'),
            'icon.max' => trans('admin.validation.max100', ['max' => 100]),
            'target.required' => trans('admin.validation.required'),
            'target.in' => trans('admin.validation.in'),
            'parent_id.integer' => trans('admin.validation.integer'),
            'parent_id.exists' => trans('admin.validation.exists'),
            'parent_id.not_in' => trans('admin.validation.in'),
            'display_order.required' => trans('admin.validation.required'),
            'display_order.integer' => trans('admin.validation.integer'),
            'display_order.min' => trans('admin.validation.min0', ['min' => 0]),
            'guard_name.required' => trans('admin.validation.required'),
            'guard_name.in' => trans('admin.validation.in'),
            'visibility.required' => trans('admin.validation.required'),
            'visibility.in' => trans('admin.validation.in'),
            'type.required' => trans('admin.validation.required'),
            'type.in' => trans('admin.validation.in'),
            'reference_id.integer' => trans('admin.validation.integer'),
            'reference_id.min' => trans('admin.validation.min1', ['min' => 1]),
            'is_active.required' => trans('admin.validation.required'),
            'is_active.boolean' => trans('admin.validation.boolean'),
            'is_system.required' => trans('admin.validation.required'),
            'is_system.boolean' => trans('admin.validation.boolean'),
        ];
    }

    private function protectsLockoutMenu(int $menuId): bool
    {
        $ids = [$menuId, ...app(TempleMenuService::class)->getDescendantIds($menuId)];

        return TempleMenu::query()
            ->whereIn('id', $ids)
            ->get(['id', 'slug', 'link', 'guard_name'])
            ->contains(static fn (TempleMenu $menu): bool => AdminMenuService::isProtectedLockoutMenu($menu));
    }
}
