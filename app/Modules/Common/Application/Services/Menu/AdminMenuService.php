<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Menu;

use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class AdminMenuService
{
    public const CACHE_KEY = 'admin:menus:all:v1';

    private const ICON_FALLBACK = 'list';

    private const VALID_ICONS = [
        'activity', 'announcement', 'award', 'bell', 'book', 'building', 'calendar',
        'calendarEvent', 'cash', 'certificate', 'check', 'clipboardList', 'clock',
        'dashboard', 'database', 'download', 'eye', 'file', 'fileCheck',
        'fileSpreadsheet', 'flower', 'folder', 'heart', 'help', 'history', 'key',
        'layout', 'list', 'lock', 'lockCheck', 'mail', 'media', 'menu', 'menu2',
        'messageCircle', 'messageDots', 'news', 'photo', 'plus', 'pray', 'retreat',
        'search', 'send', 'settings', 'shield', 'shieldCheck', 'sparkles', 'tag',
        'user', 'userCheck', 'userShield', 'users', 'usersGroup', 'video', 'volume',
        'world',
    ];

    /**
     * Build dynamic sidebar navigation from temple_menus filtered by role_menu_permissions.
     * Returns null when temple_menus has no admin records so caller can fall back safely.
     *
     * @return array<int, array<string, mixed>>|null
     */
    public function resolveAdminNavigation(Request $request, ?User $user): ?array
    {
        try {
            $menus = Schema::hasTable('temple_menus') ? $this->getCachedAdminMenus() : collect();
            $groups = null;

            if ($menus->isNotEmpty()) {
                $allowedIds = $this->resolveAllowedMenuIds($user, $menus);
                $locale = app()->getLocale();
                $byParent = $menus->whereNotNull('parent_id')->groupBy('parent_id');
                $groups = [];

                foreach ($menus->where('parent_id', null)->values() as $root) {
                    $group = $this->buildGroupNode($root, $byParent, $allowedIds, $request, $locale);
                    if ($group !== null) {
                        $groups[] = $group;
                    }
                }
            }

            return $groups;
        } catch (\Throwable) {
            return null;
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return Collection<int, TempleMenu>
     */
    private function getCachedAdminMenus(): Collection
    {
        return Cache::remember(
            self::CACHE_KEY,
            now()->addHours(6),
            static fn (): Collection => TempleMenu::query()
                ->where('guard_name', 'admin')
                ->where('is_active', true)
                ->orderBy('depth')
                ->orderBy('display_order')
                ->orderBy('id')
                ->get()
        );
    }

    public function canAccessRoute(?User $user, ?string $routeName): bool
    {
        $allowed = true;

        try {
            if ($user !== null && $routeName !== null && $routeName !== '' && Schema::hasTable('temple_menus') && Schema::hasTable('role_menu_permissions')) {
                $menus = $this->getCachedAdminMenus();
                $matched = $this->findMenuForRoute($menus, $routeName);
                if ($matched !== null) {
                    $allowedIds = $this->resolveAllowedMenuIds($user, $menus);
                    $allowed = isset($allowedIds[$matched->id]);
                }
            }
        } catch (\Throwable) {
            $allowed = true;
        }

        return $allowed;
    }

    /**
     * @param  Collection<int, TempleMenu>  $menus
     */
    private function findMenuForRoute(Collection $menus, string $routeName): ?TempleMenu
    {
        $exact = $menus->first(static fn (TempleMenu $m): bool => $m->link === $routeName);
        if ($exact instanceof TempleMenu) {
            return $exact;
        }

        $parts = explode('.', $routeName);
        $indexRoute = count($parts) >= 3 ? "{$parts[0]}.{$parts[1]}.index" : '';

        return $indexRoute !== ''
            ? $menus->first(static fn (TempleMenu $m): bool => $m->link === $indexRoute)
            : null;
    }

    /**
     * @param  Collection<int, TempleMenu>  $menus
     * @return array<int, bool>
     */
    private function resolveAllowedMenuIds(?User $user, Collection $menus): array
    {
        $result = [];

        if ($user !== null) {
            if (! Schema::hasTable('role_menu_permissions')) {
                $result = array_fill_keys($menus->pluck('id')->all(), true);
            } else {
                $result = $this->resolveRoleMenuMap($user, $menus);
            }
        }

        return $result;
    }

    /**
     * @param  Collection<int, TempleMenu>  $menus
     * @return array<int, bool>
     */
    private function resolveRoleMenuMap(User $user, Collection $menus): array
    {
        $roleIds = $user->roles()->pluck('role.id')->all();
        $result = [];

        if ($roleIds !== [] && $user->hasRole('superadmin')) {
            $deniedIds = RoleMenuPermission::query()
                ->whereIn('role_id', $roleIds)
                ->where(static function ($q): void {
                    $q->where('is_active', false)->orWhere('can_view', false);
                })
                ->pluck('menu_id')
                ->all();

            $result = array_fill_keys($menus->pluck('id')->all(), true);
            foreach ($deniedIds as $deniedId) {
                unset($result[$deniedId]);
            }
        } elseif ($roleIds !== []) {
            $permittedIds = RoleMenuPermission::query()
                ->whereIn('role_id', $roleIds)
                ->where('is_active', true)
                ->where('can_view', true)
                ->pluck('menu_id')
                ->all();

            $result = array_fill_keys($permittedIds, true);
        }

        return $result;
    }

    /**
     * @param  Collection<int, Collection<int, TempleMenu>>  $byParent
     * @param  array<int, bool>  $allowedIds
     * @return array<string, mixed>|null
     */
    private function buildGroupNode(
        TempleMenu $root,
        Collection $byParent,
        array $allowedIds,
        Request $request,
        string $locale,
    ): ?array {
        $children = $byParent->get($root->id, collect());
        $items = [];

        foreach ($children as $child) {
            $node = $this->buildItemNode($child, $byParent, $allowedIds, $request, $locale);
            if ($node !== null) {
                $items[] = $node;
            }
        }

        if ($items === [] && isset($allowedIds[$root->id]) && filled($root->link)) {
            $items[] = $this->buildLeafLink($root, $request, $locale);
        }

        if ($items === []) {
            return null;
        }

        return [
            'label' => $this->resolveLocalizedTitle($root->title, $locale),
            'items' => $items,
        ];
    }

    /**
     * @param  Collection<int, Collection<int, TempleMenu>>  $byParent
     * @param  array<int, bool>  $allowedIds
     * @return array<string, mixed>|null
     */
    private function buildItemNode(
        TempleMenu $menu,
        Collection $byParent,
        array $allowedIds,
        Request $request,
        string $locale,
    ): ?array {
        $subMenus = $byParent->get($menu->id, collect());
        if ($subMenus->isNotEmpty()) {
            $visibleChildren = [];
            foreach ($subMenus as $sub) {
                if (isset($allowedIds[$sub->id]) && filled($sub->link)) {
                    $visibleChildren[] = $this->buildLeafLink($sub, $request, $locale);
                }
            }

            return $visibleChildren === [] ? null : [
                'label' => $this->resolveLocalizedTitle($menu->title, $locale),
                'icon' => $this->normalizeIcon($menu->icon),
                'active' => collect($visibleChildren)->contains('active', true),
                'children' => $visibleChildren,
            ];
        }

        return (isset($allowedIds[$menu->id]) && filled($menu->link))
            ? $this->buildLeafLink($menu, $request, $locale)
            : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLeafLink(TempleMenu $menu, Request $request, string $locale): array
    {
        $link = (string) $menu->link;
        $isRoute = Route::has($link);
        $href = $isRoute ? route($link) : url($link);
        $active = $isRoute ? $request->routeIs($link) : $request->is(ltrim($link, '/').'*');

        return [
            'label' => $this->resolveLocalizedTitle($menu->title, $locale),
            'href' => $href,
            'icon' => $this->normalizeIcon($menu->icon),
            'active' => $active,
            'inertia' => $isRoute,
        ];
    }

    private function resolveLocalizedTitle(mixed $rawTitle, string $locale): string
    {
        $source = is_array($rawTitle) ? $rawTitle : json_decode((string) $rawTitle, true);

        return is_array($source)
            ? (string) ($source[$locale] ?? $source['vi'] ?? reset($source) ?: '')
            : (string) $rawTitle;
    }

    private function normalizeIcon(?string $icon): string
    {
        $trimmed = trim((string) $icon);
        if (in_array($trimmed, self::VALID_ICONS, true)) {
            return $trimmed;
        }

        return self::ICON_FALLBACK;
    }
}
