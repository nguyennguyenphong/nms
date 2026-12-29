<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Menu;

use App\Models\RoleMenuPermission;
use App\Models\TempleMenu;
use App\Models\User;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class AdminMenuService
{
    public const CACHE_KEY = 'admin:menus:all:v2';

    private const LEGACY_CACHE_KEY = 'admin:menus:all:v1';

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

    public static function isProtectedLockoutMenu(?TempleMenu $menu): bool
    {
        return $menu !== null
            && $menu->guard_name === 'admin'
            && ($menu->slug === 'role-menu-permissions' || $menu->link === 'admin.role-menu-permissions.index');
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::LEGACY_CACHE_KEY);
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
                ->orderBy('depth')
                ->orderBy('display_order')
                ->orderBy('id')
                ->get()
        );
    }

    public function canAccessRoute(?User $user, ?string $routeName): bool
    {
        if ($user === null || ! $user->is_active || $user->deleted_at !== null || $user->isLocked()) {
            return false;
        }

        if (AdminAuthorizationService::isExemptRoute($routeName)) {
            return true;
        }

        if ($user->hasRole('superadmin')) {
            return true;
        }

        if ($routeName === null || $routeName === '') {
            return false;
        }

        try {
            if (! Schema::hasTable('temple_menus') || ! Schema::hasTable('role_menu_permissions')) {
                return true;
            }

            $menus = $this->getCachedAdminMenus();
            if ($menus->isEmpty()) {
                return true;
            }

            $matched = $this->findMenuForRoute($menus, $routeName);
            if ($matched !== null) {
                $allowedIds = $this->resolveAllowedMenuIds($user, $menus);

                return isset($allowedIds[$matched->id]);
            }

            return true;
        } catch (\Throwable) {
            return false;
        }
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

        if ($user !== null && $user->is_active && $user->deleted_at === null && ! $user->isLocked()) {
            $isSuperadmin = $user->hasRole('superadmin');
            if (! Schema::hasTable('role_menu_permissions')) {
                $blocked = $this->collectBlockedMenuIds($menus, [], $isSuperadmin);
                $all = array_fill_keys($menus->pluck('id')->map(static fn ($id): int => (int) $id)->all(), true);
                $result = $this->filterByRoutePermissions($user, $menus, array_diff_key($all, $blocked));
            } else {
                $result = $this->resolveRoleMenuMap($user, $menus, $isSuperadmin);
            }
        }

        return $result;
    }

    /**
     * @param  Collection<int, TempleMenu>  $menus
     * @return array<int, bool>
     */
    private function resolveRoleMenuMap(User $user, Collection $menus, bool $isSuperadmin = false): array
    {
        $roleIds = $user->roles()->pluck('role.id')->all();
        $result = [];

        if ($roleIds !== []) {
            [$grantedMap, $explicitlyDeniedIds] = $this->partitionRolePermissions($roleIds);
            $blocked = $this->collectBlockedMenuIds($menus, $explicitlyDeniedIds, $isSuperadmin);
            $baseAllowed = $isSuperadmin
                ? array_fill_keys($menus->pluck('id')->map(static fn ($id): int => (int) $id)->all(), true)
                : $grantedMap;

            $result = $this->filterByRoutePermissions($user, $menus, array_diff_key($baseAllowed, $blocked));
        }

        return $result;
    }

    /**
     * Interconnect menu visibility with RBAC route permissions so menus whose target
     * route permission is revoked/inactive are automatically hidden from the sidebar.
     *
     * @param  Collection<int, TempleMenu>  $menus
     * @param  array<int, bool>  $menuAllowedIds
     * @return array<int, bool>
     */
    private function filterByRoutePermissions(User $user, Collection $menus, array $menuAllowedIds): array
    {
        $authService = app(AdminAuthorizationService::class);
        foreach ($menus as $menu) {
            $id = (int) $menu->id;
            $link = trim((string) $menu->link);
            if (isset($menuAllowedIds[$id]) && $link !== '' && Route::has($link) && ! $authService->canAccessRoute($user, $link, 'GET')) {
                unset($menuAllowedIds[$id]);
            }
        }

        return $menuAllowedIds;
    }

    /**
     * @param  array<int, mixed>  $roleIds
     * @return array{0: array<int, bool>, 1: list<int>}
     */
    private function partitionRolePermissions(array $roleIds): array
    {
        $rows = RoleMenuPermission::query()
            ->whereIn('role_id', $roleIds)
            ->whereHas('role', static fn ($q) => $q->where('is_active', true))
            ->get(['menu_id', 'is_active', 'can_view']);

        $grantedMap = [];
        $seenMap = [];
        foreach ($rows as $row) {
            $menuId = (int) $row->menu_id;
            $seenMap[$menuId] = true;
            if ((bool) $row->is_active && (bool) $row->can_view) {
                $grantedMap[$menuId] = true;
            }
        }

        return [$grantedMap, array_keys(array_diff_key($seenMap, $grantedMap))];
    }

    /**
     * Cascade inactive or explicitly denied parent menus down to all descendants,
     * while protecting the core menu-permissions entry against accidental self-lockout.
     *
     * @param  Collection<int, TempleMenu>  $menus
     * @param  list<int>  $explicitlyDeniedIds
     * @return array<int, bool>
     */
    private function collectBlockedMenuIds(Collection $menus, array $explicitlyDeniedIds, bool $isSuperadmin = false): array
    {
        $byId = $menus->keyBy('id');
        $byParent = $menus->whereNotNull('parent_id')->groupBy('parent_id');
        $blocked = [];

        foreach ($explicitlyDeniedIds as $deniedId) {
            if (! ($isSuperadmin && self::isProtectedLockoutMenu($byId->get($deniedId)))) {
                $blocked[$deniedId] = true;
            }
        }

        foreach ($menus as $menu) {
            if (! $menu->is_active && ! ($isSuperadmin && self::isProtectedLockoutMenu($menu))) {
                $blocked[(int) $menu->id] = true;
            }
        }

        $queue = array_keys($blocked);
        while ($queue !== []) {
            $currentId = array_shift($queue);
            foreach ($byParent->get($currentId, collect()) as $child) {
                $childId = (int) $child->id;
                if (! isset($blocked[$childId]) && ! ($isSuperadmin && self::isProtectedLockoutMenu($child))) {
                    $blocked[$childId] = true;
                    $queue[] = $childId;
                }
            }
        }

        return $blocked;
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
     * @param  array<int, bool>  $visited
     * @return array<string, mixed>|null
     */
    private function buildItemNode(
        TempleMenu $menu,
        Collection $byParent,
        array $allowedIds,
        Request $request,
        string $locale,
        array $visited = [],
        array $siblingLinks = [],
    ): ?array {
        $menuId = (int) $menu->id;
        $subMenus = isset($visited[$menuId]) ? collect() : $byParent->get($menuId, collect());

        if ($subMenus->isNotEmpty()) {
            $nextVisited = $visited + [$menuId => true];
            $siblingLinks = $subMenus
                ->pluck('link')
                ->filter(static fn (mixed $value): bool => is_string($value) && trim($value) !== '')
                ->map(static fn (string $value): string => trim($value))
                ->values()
                ->all();
            $visibleChildren = [];
            foreach ($subMenus as $sub) {
                $childNode = $this->buildItemNode($sub, $byParent, $allowedIds, $request, $locale, $nextVisited, $siblingLinks);
                if ($childNode !== null) {
                    $visibleChildren[] = $childNode;
                }
            }

            return $visibleChildren === [] ? null : [
                'label' => $this->resolveLocalizedTitle($menu->title, $locale),
                'icon' => $this->normalizeIcon($menu->icon),
                'active' => collect($visibleChildren)->contains('active', true),
                'children' => $visibleChildren,
            ];
        }

        return (isset($allowedIds[$menuId]) && filled($menu->link))
            ? $this->buildLeafLink($menu, $request, $locale, $siblingLinks)
            : null;
    }

    /**
     * @param  array<int, string>  $siblingLinks
     * @return array<string, mixed>
     */
    private function buildLeafLink(TempleMenu $menu, Request $request, string $locale, array $siblingLinks = []): array
    {
        $link = trim((string) $menu->link);
        $isRoute = Route::has($link);
        $href = $isRoute ? route($link) : url($link);
        $active = $isRoute
            ? $this->isRouteActive($link, $request, $siblingLinks)
            : $request->is(ltrim($link, '/').'*');

        return [
            'label' => $this->resolveLocalizedTitle($menu->title, $locale),
            'href' => $href,
            'icon' => $this->normalizeIcon($menu->icon),
            'active' => $active,
            'inertia' => $isRoute,
        ];
    }

    /**
     * @param  array<int, string>  $siblingLinks
     */
    private function isRouteActive(string $link, Request $request, array $siblingLinks): bool
    {
        $active = $request->routeIs($link);

        if (! $active && str_ends_with($link, '.index')) {
            $prefix = substr($link, 0, -5);
            $currentRoute = (string) ($request->route()?->getName() ?? '');
            $active = $request->routeIs($prefix.'*') && ! in_array($currentRoute, $siblingLinks, true);
        }

        return $active;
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
