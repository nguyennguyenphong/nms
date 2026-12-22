<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Authorization;

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminAuthorizationService
{
    public const MODEL_CACHE_KEY = 'admin:auth:models_registry:v1';

    private const MENU_CACHE_KEYS = [
        'admin:menus:all:v2',
        'admin:menus:all:v1',
    ];

    private const RESOURCE_ALIASES = [
        'role' => ['role', 'roles'],
        'roles' => ['roles', 'role'],
        'role_user' => ['role_user', 'role_users'],
        'role_users' => ['role_users', 'role_user'],
        'permission_role' => ['permission_role', 'permission_roles'],
        'permission_roles' => ['permission_roles', 'permission_role'],
    ];

    private const CORE_GOVERNANCE_ACTIONS = [
        'role' => ['read', 'update'],
        'roles' => ['read', 'update'],
        'permissions' => ['read', 'update'],
        'role_user' => ['read', 'create', 'update', 'delete'],
        'role_users' => ['read', 'create', 'update', 'delete'],
        'permission_role' => ['read', 'create', 'update', 'delete'],
        'permission_roles' => ['read', 'create', 'update', 'delete'],
        'role_menu_permissions' => ['read', 'create', 'update', 'delete'],
        'temple_menus' => ['read', 'update'],
    ];

    private const EXEMPT_ROUTE_SEGMENTS = [
        'auth' => true,
        'dashboard' => true,
        'ping' => true,
        'rich-editor' => true,
        'system' => true,
    ];

    private const ROUTE_SEGMENT_TO_RESOURCE = [
        'activity-log' => 'activity_logs',
        'bookmark' => 'bookmarks',
        'buddhist' => 'buddhists',
        'charity-activity' => 'charity_activities',
        'comments' => 'comments',
        'content-revision' => 'content_revisions',
        'content-setting' => 'content_settings',
        'dharma-voice' => 'temple_dharma_voices',
        'dharma-voice-category' => 'temple_dharma_voice_categories',
        'donation' => 'donations',
        'donation-fund' => 'donation_funds',
        'email-subscriber' => 'email_subscribers',
        'event-registration' => 'event_registrations',
        'export-templates' => 'export_templates',
        'faqs' => 'faqs',
        'like' => 'likes',
        'media-folder' => 'media_folders',
        'memorial-tablet' => 'memorial_tablets',
        'model' => 'models',
        'model-has-media' => 'model_has_media',
        'monastic' => 'monastics',
        'pages' => 'pages',
        'password-reset-token' => 'password_reset_tokens',
        'permission' => 'permissions',
        'permission-model' => 'permission_models',
        'permission-role' => 'permission_roles',
        'personal-access-token' => 'personal_access_tokens',
        'prayer-request' => 'prayer_requests',
        'retreat' => 'retreats',
        'retreat-category' => 'retreat_categories',
        'role' => 'roles',
        'role-menu-permissions' => 'role_menu_permissions',
        'role-user' => 'role_users',
        'rules' => 'temple_rules',
        'security-log' => 'security_logs',
        'setting' => 'settings',
        'taggable' => 'taggables',
        'temple-abbot' => 'temple_abbots',
        'temple-achievements' => 'temple_achievements',
        'temple-event' => 'temple_events',
        'temple-event-category' => 'temple_event_categories',
        'temple-gallery' => 'temple_galleries',
        'temple-gallery-category' => 'temple_gallery_categories',
        'temple-heroes' => 'temple_heroes',
        'temple-history-timeline' => 'temple_history_timelines',
        'temple-info' => 'temple_info',
        'temple-media' => 'temple_media',
        'temple-menus' => 'temple_menus',
        'temple-news' => 'temple_news',
        'temple-news-category' => 'temple_news_categories',
        'temple-notification-campaign' => 'temple_notification_campaigns',
        'temple-notification-category' => 'temple_notification_categories',
        'temple-notification-log' => 'temple_notification_logs',
        'temple-notification-template' => 'temple_notification_templates',
        'temple-refuge-periods' => 'temple_refuge_periods',
        'temple-refuge-registrations' => 'temple_refuge_registrations',
        'temple-scripture' => 'temple_scriptures',
        'temple-scripture-category' => 'temple_scripture_categories',
        'temple-tags' => 'temple_tags',
        'temple-web-announcements' => 'temple_web_announcements',
        'user' => 'users',
        'user-sessions' => 'user_sessions',
        'volunteer-assignments' => 'volunteer_assignments',
        'volunteer-team-members' => 'volunteer_team_members',
        'volunteer-teams' => 'volunteer_teams',
    ];

    /**
     * @return list<string>
     */
    public static function expandResourceAliases(string $resource): array
    {
        $normalized = mb_strtolower(trim($resource));

        return self::RESOURCE_ALIASES[$normalized] ?? [$normalized];
    }

    public static function isCoreGovernancePermission(?string $resource, ?string $action): bool
    {
        $res = mb_strtolower(trim((string) $resource));
        $act = mb_strtolower(trim((string) $action));

        return isset(self::CORE_GOVERNANCE_ACTIONS[$res])
            && in_array($act, self::CORE_GOVERNANCE_ACTIONS[$res], true);
    }

    public function clearCaches(): void
    {
        Cache::forget(self::MODEL_CACHE_KEY);
        foreach (self::MENU_CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    public function isResourceActiveInModelRegistry(string $resource): bool
    {
        $active = true;

        try {
            if (Schema::hasTable('models')) {
                $map = $this->getModelRegistryStatusMap();
                $aliases = self::expandResourceAliases($resource);
                $matchedStates = [];

                foreach ($aliases as $alias) {
                    if (array_key_exists($alias, $map)) {
                        $matchedStates[] = $map[$alias];
                    }
                }

                if ($matchedStates !== []) {
                    $active = in_array(true, $matchedStates, true);
                }
            }
        } catch (\Throwable) {
            $active = true;
        }

        return $active;
    }

    public function resolvePermissionForRoute(?string $routeName, string $httpMethod = 'GET'): ?string
    {
        $result = null;
        if ($routeName !== null && str_starts_with($routeName, 'admin.')) {
            $parts = explode('.', $routeName);
            $segment = $parts[1] ?? '';
            if ($segment !== '' && ! isset(self::EXEMPT_ROUTE_SEGMENTS[$segment])) {
                $resource = self::ROUTE_SEGMENT_TO_RESOURCE[$segment] ?? str_replace('-', '_', $segment);
                $action = $this->resolveActionFromSuffix((string) end($parts), $httpMethod);
                $result = "{$resource}.{$action}";
            }
        }

        return $result;
    }

    public function canAccessRoute(?User $user, ?string $routeName, string $httpMethod = 'GET'): bool
    {
        $allowed = $user !== null;

        if ($allowed) {
            $permission = $this->resolvePermissionForRoute($routeName, $httpMethod);
            if ($permission !== null && Schema::hasTable('permissions')) {
                [$resource] = explode('.', $permission, 2);
                $aliases = self::expandResourceAliases($resource);
                $hasConfiguredPermissions = Permission::withTrashed()->whereIn('resource', $aliases)->exists();
                $allowed = ! $hasConfiguredPermissions || $user->canDo($permission);
            }
        }

        return $allowed;
    }

    public function canAuthenticateAdmin(User $user): bool
    {
        $eligible = $user->is_active && $user->deleted_at === null && ! $user->isLocked();
        $allowed = false;

        if ($eligible) {
            $roles = $user->roles()->get(['role.id', 'role.role_name']);
            if ($roles->isNotEmpty()) {
                $hasBuiltInAdminRole = $roles->contains(
                    static fn (Role $r): bool => in_array($r->role_name, ['superadmin', 'admin'], true)
                );
                $roleIds = $roles->pluck('id')->map(static fn ($id): int => (int) $id)->all();
                $allowed = $hasBuiltInAdminRole || $this->rolesHaveAdminGrants($roleIds);
            }
        }

        return $allowed;
    }

    public function revokeSessionsIfUnauthorized(int ...$userIds): void
    {
        $uniqueIds = array_values(array_unique(array_filter($userIds, static fn (int $id): bool => $id > 0)));
        if ($uniqueIds === []) {
            return;
        }

        foreach ($uniqueIds as $userId) {
            if ($this->shouldRevokeUserSessions($userId)) {
                $this->terminateUserSessions($userId);
            }
        }
    }

    public function forceRevokeAllUserSessions(int $userId): void
    {
        if ($userId > 0) {
            $this->terminateUserSessions($userId);
        }
    }

    /**
     * @param  list<int>  $roleIds
     */
    private function rolesHaveAdminGrants(array $roleIds): bool
    {
        $hasPermGrant = Schema::hasTable('permission_role')
            && PermissionRole::query()
                ->whereIn('role_id', $roleIds)
                ->where('is_active', true)
                ->whereHas('permission', static fn ($q) => $q->where('is_active', true))
                ->exists();

        $hasMenuGrant = ! $hasPermGrant
            && Schema::hasTable('role_menu_permissions')
            && RoleMenuPermission::query()
                ->whereIn('role_id', $roleIds)
                ->where('is_active', true)
                ->where('can_view', true)
                ->whereHas('menu', static fn ($q) => $q->where('guard_name', 'admin')->where('is_active', true))
                ->exists();

        return $hasPermGrant || $hasMenuGrant;
    }

    private function shouldRevokeUserSessions(int $userId): bool
    {
        $user = User::withTrashed()->whereKey($userId)->first();
        if ($user === null || ! $user->is_active || $user->deleted_at !== null || $user->isLocked()) {
            return true;
        }

        $hasRoleHistory = Schema::hasTable('role_user')
            && RoleUser::withTrashed()->where('user_id', $userId)->exists();

        return $hasRoleHistory && ! $user->roles()->exists();
    }

    private function terminateUserSessions(int $userId): void
    {
        try {
            if (Schema::hasTable('user_sessions')) {
                UserSession::withoutEvents(static function () use ($userId): void {
                    UserSession::query()
                        ->where('user_id', $userId)
                        ->whereNull('revoked_at')
                        ->update(['revoked_at' => now()]);
                });
            }

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $userId)->delete();
            }
        } catch (\Throwable) {
            // Never block domain transaction if session storage table is unavailable
        }
    }

    /**
     * @return array<string, bool>
     */
    private function getModelRegistryStatusMap(): array
    {
        return Cache::remember(
            self::MODEL_CACHE_KEY,
            now()->addHours(6),
            static function (): array {
                $rows = SystemModel::withTrashed()
                    ->whereNotNull('table_name')
                    ->get(['table_name', 'is_active', 'deleted_at']);

                $map = [];
                foreach ($rows as $row) {
                    $name = mb_strtolower(trim((string) $row->table_name));
                    if ($name !== '') {
                        $isRowActive = $row->deleted_at === null && (bool) $row->is_active;
                        $map[$name] = ($map[$name] ?? false) || $isRowActive;
                    }
                }

                return $map;
            }
        );
    }

    private function resolveActionFromSuffix(string $suffix, string $httpMethod): string
    {
        $lower = mb_strtolower($suffix);
        $method = strtoupper($httpMethod);
        $action = 'read';

        $isDelete = in_array($lower, ['confirmdelete', 'delete', 'destroy'], true)
            || str_starts_with($lower, 'revoke')
            || $method === 'DELETE';

        $isUpdate = in_array($lower, ['edit', 'update', 'lock', 'resetpassword', 'publish', 'approve', 'reject'], true)
            || in_array($method, ['PUT', 'PATCH'], true)
            || ($method === 'POST' && ! str_starts_with($lower, 'export') && ! str_starts_with($lower, 'search'));

        if (in_array($lower, ['create', 'store'], true)) {
            $action = 'create';
        } elseif ($isDelete) {
            $action = 'delete';
        } elseif ($isUpdate) {
            $action = 'update';
        }

        return $action;
    }
}
