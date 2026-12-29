<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Authorization;

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionModel;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminAuthorizationService
{
    public const MODEL_CACHE_KEY = 'admin:auth:models_registry:v2';

    private const LEGACY_MODEL_CACHE_KEY = 'admin:auth:models_registry:v1';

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

    /**
     * Routes accessible to any authenticated active administrator
     * (personal self-service account security/settings, auth endpoints, dashboard shell, ping, rich-editor upload).
     */
    private const EXEMPT_ROUTE_SEGMENTS = [
        'account' => true,
        'auth' => true,
        'dashboard' => true,
        'ping' => true,
        'rich-editor' => true,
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
        'system' => 'permissions',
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

    public static function isExemptRoute(?string $routeName): bool
    {
        if ($routeName === null || ! str_starts_with($routeName, 'admin.')) {
            return false;
        }

        $parts = explode('.', $routeName);
        $segment = $parts[1] ?? '';

        return $segment !== '' && isset(self::EXEMPT_ROUTE_SEGMENTS[$segment]);
    }

    public function clearCaches(): void
    {
        Cache::forget(self::MODEL_CACHE_KEY);
        Cache::forget(self::LEGACY_MODEL_CACHE_KEY);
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
            $active = false;
        }

        return $active;
    }

    /**
     * Apply `permission_models` + `models` active status constraints onto a Permission query.
     *
     * Enterprise rule:
     * - If `permission_models` exists and a permission has any mapping(s) configured (even inactive or soft-deleted),
     *   it MUST have at least one active, non-deleted `permission_models` row pointing to an active, non-deleted
     *   `models` row (and matching `record_id IS NULL` or `record_id = $recordId`).
     * - Permissions with zero `permission_models` rows remain valid so standalone custom permissions continue working.
     *
     * @param  Builder<Permission>  $query
     */
    public function constrainActivePermissionModels(Builder $query, ?int $recordId = null): void
    {
        if (! Schema::hasTable('permission_models')) {
            return;
        }

        $hasModelsTable = Schema::hasTable('models');

        $query->where(static function (Builder $outer) use ($recordId, $hasModelsTable): void {
            // Case 1: No permission_models row was ever registered for this permission
            $outer->whereNotExists(static function ($sub): void {
                $sub->select(DB::raw(1))
                    ->from('permission_models')
                    ->whereColumn('permission_models.permission_id', 'permissions.id');
            })
            // Case 2: At least one active, non-deleted permission_models mapping (and active model) allows access
                ->orWhereExists(static function ($sub) use ($recordId, $hasModelsTable): void {
                    $sub->select(DB::raw(1))
                        ->from('permission_models')
                        ->whereColumn('permission_models.permission_id', 'permissions.id')
                        ->whereNull('permission_models.deleted_at')
                        ->where('permission_models.is_active', true)
                        ->where(static function ($recQuery) use ($recordId): void {
                            $recQuery->whereNull('permission_models.record_id');
                            if ($recordId !== null && $recordId > 0) {
                                $recQuery->orWhere('permission_models.record_id', $recordId);
                            }
                        });

                    if ($hasModelsTable) {
                        $sub->whereExists(static function ($modelSub): void {
                            $modelSub->select(DB::raw(1))
                                ->from('models')
                                ->whereColumn('models.id', 'permission_models.model_id')
                                ->whereNull('models.deleted_at')
                                ->where('models.is_active', true);
                        });
                    }
                });
        });
    }

    public function resolveResourceForRoute(?string $routeName): ?string
    {
        if ($routeName === null || ! str_starts_with($routeName, 'admin.')) {
            return null;
        }

        $parts = explode('.', $routeName);
        $segment = $parts[1] ?? '';
        if ($segment === '' || isset(self::EXEMPT_ROUTE_SEGMENTS[$segment])) {
            return null;
        }

        return self::ROUTE_SEGMENT_TO_RESOURCE[$segment] ?? str_replace('-', '_', $segment);
    }

    public function resolvePermissionForRoute(?string $routeName, string $httpMethod = 'GET'): ?string
    {
        $resource = $this->resolveResourceForRoute($routeName);
        if ($resource === null || $routeName === null) {
            return null;
        }

        $parts = explode('.', $routeName);
        $action = $this->resolveActionFromSuffix((string) end($parts), $httpMethod);

        return "{$resource}.{$action}";
    }

    /**
     * Resolve CRUD UI capabilities for the current route's module resource so frontend
     * tables, headers, and forms strictly hide/lock actions the user's role lacks.
     *
     * @return array{
     *     resource: string|null,
     *     routeAction: string|null,
     *     isListing: bool,
     *     canCreate: bool,
     *     canRead: bool,
     *     canUpdate: bool,
     *     canDelete: bool
     * }
     */
    public function resolveModuleAbilities(
        ?User $user,
        ?string $routeName,
        string $httpMethod = 'GET',
        ?int $recordId = null,
    ): array {
        if ($user === null || ! $user->is_active || $user->deleted_at !== null || $user->isLocked()) {
            return [
                'resource' => null,
                'routeAction' => null,
                'isListing' => false,
                'canCreate' => false,
                'canRead' => false,
                'canUpdate' => false,
                'canDelete' => false,
            ];
        }

        $resource = $this->resolveResourceForRoute($routeName);
        if ($resource === null) {
            // Exempt self-service routes (account settings/security, dashboard)
            return [
                'resource' => null,
                'routeAction' => null,
                'isListing' => false,
                'canCreate' => true,
                'canRead' => true,
                'canUpdate' => true,
                'canDelete' => true,
            ];
        }

        $parts = $routeName !== null ? explode('.', $routeName) : [];
        $suffix = mb_strtolower((string) end($parts));
        $routeAction = $this->resolveActionFromSuffix($suffix, $httpMethod);

        return [
            'resource' => $resource,
            'routeAction' => $routeAction,
            'isListing' => in_array($suffix, ['index', 'list'], true),
            'canCreate' => $user->canDo("{$resource}.create"),
            'canRead' => $user->canDo("{$resource}.read", $recordId),
            'canUpdate' => $user->canDo("{$resource}.update", $recordId),
            'canDelete' => $user->canDo("{$resource}.delete", $recordId),
        ];
    }

    /**
     * Strictly authorize route access (Fail-Closed / Default-Deny for all non-superadmin users).
     */
    public function canAccessRoute(
        ?User $user,
        ?string $routeName,
        string $httpMethod = 'GET',
        ?int $recordId = null,
    ): bool {
        if ($user === null || ! $user->is_active || $user->deleted_at !== null || $user->isLocked()) {
            return false;
        }

        if ($routeName === null || $routeName === '') {
            return $user->hasRole('superadmin');
        }

        $permission = $this->resolvePermissionForRoute($routeName, $httpMethod);
        if ($permission === null) {
            return true;
        }

        return $user->canDo($permission, $recordId);
    }

    public function canAuthenticateAdmin(User $user): bool
    {
        $eligible = (bool) $user->is_active && $user->deleted_at === null && ! $user->isLocked();
        if (! $eligible) {
            return false;
        }

        $roles = $user->roles()->get(['role.id', 'role.role_name']);
        if ($roles->isEmpty()) {
            return false;
        }

        $isSuperadmin = $roles->contains(
            static fn (Role $r): bool => $r->role_name === 'superadmin'
        );
        if ($isSuperadmin) {
            return true;
        }

        $roleIds = $roles->pluck('id')->map(static fn ($id): int => (int) $id)->all();

        return $this->rolesHaveAdminGrants($roleIds);
    }

    /**
     * Return all effective active permission strings (e.g. "temple_news.read") for UI capability checks.
     *
     * @return list<string>
     */
    public function getEffectivePermissionsForUser(?User $user): array
    {
        if ($user === null || ! $user->is_active || $user->deleted_at !== null || $user->isLocked()) {
            return [];
        }

        if (! Schema::hasTable('permissions') || ! Schema::hasTable('permission_role')) {
            return [];
        }

        $roleIds = $user->roles()->pluck('role.id')->map(static fn ($id): int => (int) $id)->all();
        if ($roleIds === []) {
            return [];
        }

        $query = Permission::query()
            ->where('permissions.is_active', true)
            ->whereExists(static function ($sub) use ($roleIds): void {
                $sub->select(DB::raw(1))
                    ->from('permission_role')
                    ->whereColumn('permission_role.permission_id', 'permissions.id')
                    ->whereIn('permission_role.role_id', $roleIds)
                    ->whereNull('permission_role.deleted_at')
                    ->where('permission_role.is_active', true);
            });

        $this->constrainActivePermissionModels($query);

        $rows = $query->get(['permission_name', 'resource', 'action']);
        $effective = [];

        foreach ($rows as $row) {
            $resource = trim((string) $row->resource);
            $action = trim((string) $row->action);

            if ($resource !== '' && ! $this->isResourceActiveInModelRegistry($resource)) {
                continue;
            }

            if ($resource !== '' && $action !== '') {
                foreach (self::expandResourceAliases($resource) as $alias) {
                    $effective["{$alias}.{$action}"] = true;
                }
            }

            $name = trim((string) $row->permission_name);
            if ($name !== '') {
                $effective[$name] = true;
            }
        }

        return array_keys($effective);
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
        $hasPermGrant = false;
        if (Schema::hasTable('permission_role') && Schema::hasTable('permissions')) {
            $permQuery = Permission::query()
                ->where('permissions.is_active', true)
                ->whereExists(static function ($sub) use ($roleIds): void {
                    $sub->select(DB::raw(1))
                        ->from('permission_role')
                        ->whereColumn('permission_role.permission_id', 'permissions.id')
                        ->whereIn('permission_role.role_id', $roleIds)
                        ->whereNull('permission_role.deleted_at')
                        ->where('permission_role.is_active', true);
                });

            $this->constrainActivePermissionModels($permQuery);
            $hasPermGrant = $permQuery->exists();
        }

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

        return $user === null || ! $this->canAuthenticateAdmin($user);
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
                    ->get(['table_name', 'display_name', 'is_active', 'deleted_at']);

                $map = [];
                foreach ($rows as $row) {
                    $isRowActive = $row->deleted_at === null && (bool) $row->is_active;
                    foreach ([(string) $row->table_name, (string) ($row->display_name ?? '')] as $rawKey) {
                        $name = mb_strtolower(trim($rawKey));
                        if ($name !== '') {
                            $map[$name] = ($map[$name] ?? false) || $isRowActive;
                        }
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

        $isUpdate = in_array($lower, ['edit', 'update', 'lock', 'resetpassword', 'publish', 'approve', 'reject', 'sync'], true)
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
