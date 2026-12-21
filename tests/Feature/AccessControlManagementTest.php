<?php

use App\Models\Model as SystemModel;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\RoleUser;
use App\Models\TempleMenu;
use App\Models\User;
use App\Models\UserSession;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use Database\Seeders\ModelSeeder;
use Database\Seeders\PermissionRoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleMenuPermissionSeeder;
use Database\Seeders\TempleMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'username' => 'access_admin',
        'email' => 'access.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->admin, 'admin');
});

test('role module supports Inertia CRUD, system role protection, and soft delete', function () {
    $systemRole = $this->superadminRole;

    $this->get(route('admin.role.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/role/index')
            ->where('totalRoles', 1)
            ->where('systemRoles', 1)
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
        );

    $this->get(route('admin.role.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role/create'));

    $this->post(route('admin.role.store'), [
        'role_name' => 'content_editor',
        'description' => 'Manages articles',
        'is_system' => false,
        'is_active' => true,
    ])->assertRedirect();

    $role = Role::query()->where('role_name', 'content_editor')->firstOrFail();

    $this->get(route('admin.role.show', ['id' => $role->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/role/show')
            ->where('item.id', $role->id)
        );

    // Unchanged update -> info
    $this->put(route('admin.role.update', ['id' => $role->id]), [
        'role_name' => 'content_editor',
        'description' => 'Manages articles',
        'is_system' => false,
        'is_active' => true,
    ])->assertSessionHas('type', 'info');

    // System role cannot be renamed, deactivated, or deleted
    $this->put(route('admin.role.update', ['id' => $systemRole->id]), [
        'role_name' => 'renamed_superadmin',
        'description' => 'Attempt rename',
        'is_system' => true,
        'is_active' => false,
    ])->assertSessionHas('type', 'error');

    $this->get(route('admin.role.confirmDelete', ['id' => $systemRole->id]))
        ->assertRedirect(route('admin.role.index'))
        ->assertSessionHas('type', 'error');
    $this->delete(route('admin.role.delete', ['id' => $systemRole->id]))
        ->assertSessionHas('type', 'error');

    // Regular role delete flow
    $this->get(route('admin.role.confirmDelete', ['id' => $role->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role/delete'));

    $this->delete(route('admin.role.delete', ['id' => $role->id]))
        ->assertRedirect(route('admin.role.index'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('role', ['id' => $role->id]);
});

test('permission module supports Inertia CRUD, unique resource-action validation, and soft delete restore', function () {
    $this->get(route('admin.permission.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/permission/index')
            ->where('filters.sortBy', 'updatedAt')
        );

    $this->get(route('admin.permission.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission/create'));

    $this->post(route('admin.permission.store'), [
        'permission_name' => 'Create News',
        'resource' => 'news',
        'action' => 'create',
        'description' => 'Create temple news',
        'is_active' => true,
    ])->assertRedirect();

    $permission = Permission::query()->where('resource', 'news')->where('action', 'create')->firstOrFail();

    // Invalid resource/action format rejected
    $this->post(route('admin.permission.store'), [
        'permission_name' => 'Invalid Format',
        'resource' => 'invalid resource!',
        'action' => 'bad action',
        'is_active' => true,
    ])->assertSessionHasErrors(['resource', 'action']);

    // Duplicate resource+action rejected
    $this->post(route('admin.permission.store'), [
        'permission_name' => 'Create News Duplicate',
        'resource' => 'news',
        'action' => 'create',
        'is_active' => true,
    ])->assertSessionHasErrors('action');

    // Non-standard action rejected
    $this->post(route('admin.permission.store'), [
        'permission_name' => 'Custom Action News',
        'resource' => 'news',
        'action' => 'custom_action',
        'is_active' => true,
    ])->assertSessionHasErrors('action');

    $this->get(route('admin.permission.show', ['id' => $permission->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/permission/show')
            ->where('item.roles', [])
        );

    $this->get(route('admin.permission.confirmDelete', ['id' => $permission->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission/delete'));

    $this->delete(route('admin.permission.delete', ['id' => $permission->id]))
        ->assertRedirect(route('admin.permission.index'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('permissions', ['id' => $permission->id]);

    // Re-creating same resource+action restores cleanly
    $this->post(route('admin.permission.store'), [
        'permission_name' => 'Create News Restored',
        'resource' => 'news',
        'action' => 'create',
        'is_active' => true,
    ])->assertRedirect(route('admin.permission.show', ['id' => $permission->id]));
});

test('role-user module manages assignments, revocation timestamps, and prevents duplicates', function () {
    $member = User::factory()->create(['username' => 'member_one', 'is_active' => true]);
    $role = Role::query()->create(['role_name' => 'moderator', 'is_active' => true]);

    $this->get(route('admin.role-user.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role-user/index'));

    $this->get(route('admin.role-user.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role-user/create'));

    $this->post(route('admin.role-user.store'), [
        'user_id' => $member->id,
        'role_id' => $role->id,
        'is_active' => true,
    ])->assertRedirect();

    $assignment = RoleUser::query()->where('user_id', $member->id)->where('role_id', $role->id)->firstOrFail();
    expect($assignment->assigned_by)->toBe($this->admin->id)
        ->and($assignment->revoked_at)->toBeNull();

    // Duplicate rejected
    $this->post(route('admin.role-user.store'), [
        'user_id' => $member->id,
        'role_id' => $role->id,
        'is_active' => true,
    ])->assertSessionHasErrors('role_id');

    $this->get(route('admin.role-user.show', ['id' => $assignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role-user/show'));

    // Revoke sets revoked_at and revoked_by
    $this->put(route('admin.role-user.update', ['id' => $assignment->id]), [
        'user_id' => $member->id,
        'role_id' => $role->id,
        'is_active' => false,
    ])->assertRedirect(route('admin.role-user.show', ['id' => $assignment->id]));

    $assignment->refresh();
    expect($assignment->is_active)->toBeFalse()
        ->and($assignment->revoked_at)->not->toBeNull()
        ->and($assignment->revoked_by)->toBe($this->admin->id);

    $this->get(route('admin.role-user.confirmDelete', ['id' => $assignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/role-user/delete'));

    $this->delete(route('admin.role-user.delete', ['id' => $assignment->id]))
        ->assertRedirect(route('admin.role-user.index'));

    $this->assertSoftDeleted('role_user', ['id' => $assignment->id]);

    // Last active superadmin assignment cannot be revoked or deleted
    $lastSuperadminAssignment = RoleUser::query()
        ->where('user_id', $this->admin->id)
        ->where('role_id', $this->superadminRole->id)
        ->firstOrFail();

    $this->put(route('admin.role-user.update', ['id' => $lastSuperadminAssignment->id]), [
        'user_id' => $this->admin->id,
        'role_id' => $this->superadminRole->id,
        'is_active' => false,
    ])->assertSessionHas('type', 'error');

    $this->delete(route('admin.role-user.delete', ['id' => $lastSuperadminAssignment->id]))
        ->assertSessionHas('type', 'error');

    $this->assertNotSoftDeleted('role_user', ['id' => $lastSuperadminAssignment->id]);
});

test('permission-role module manages role permissions, prevents duplicates, and restores soft-deleted entries', function () {
    $role = Role::query()->create(['role_name' => 'auditor', 'is_active' => true]);
    $permission = Permission::query()->create([
        'permission_name' => 'View Logs',
        'resource' => 'logs',
        'action' => 'read',
        'is_active' => true,
    ]);

    $this->get(route('admin.permission-role.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission-role/index'));

    $this->get(route('admin.permission-role.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission-role/create'));

    $this->post(route('admin.permission-role.store'), [
        'role_id' => $role->id,
        'permission_id' => $permission->id,
        'is_active' => true,
    ])->assertRedirect();

    $assignment = PermissionRole::query()
        ->where('role_id', $role->id)
        ->where('permission_id', $permission->id)
        ->firstOrFail();

    // Duplicate rejected
    $this->post(route('admin.permission-role.store'), [
        'role_id' => $role->id,
        'permission_id' => $permission->id,
        'is_active' => true,
    ])->assertSessionHasErrors('permission_id');

    $this->get(route('admin.permission-role.show', ['id' => $assignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission-role/show'));

    $this->get(route('admin.permission-role.confirmDelete', ['id' => $assignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/permission-role/delete'));

    $this->delete(route('admin.permission-role.delete', ['id' => $assignment->id]))
        ->assertRedirect(route('admin.permission-role.index'));

    $this->assertSoftDeleted('permission_role', ['id' => $assignment->id]);

    // Re-create restores softly deleted record
    $this->post(route('admin.permission-role.store'), [
        'role_id' => $role->id,
        'permission_id' => $permission->id,
        'is_active' => true,
    ])->assertRedirect(route('admin.permission-role.show', ['id' => $assignment->id]));
});

test('revoking or deactivating role, permission, role-user, or permission-role immediately blocks user actions', function () {
    $operator = User::factory()->create([
        'username' => 'rbac_operator',
        'email' => 'rbac.operator@example.test',
        'is_active' => true,
    ]);
    $role = Role::query()->create([
        'role_name' => 'rbac_viewer',
        'is_active' => true,
    ]);
    $readPerm = Permission::query()->create([
        'permission_name' => 'View Roles',
        'resource' => 'roles',
        'action' => 'read',
        'is_active' => true,
    ]);
    $permRole = PermissionRole::query()->create([
        'role_id' => $role->id,
        'permission_id' => $readPerm->id,
        'is_active' => true,
    ]);
    $roleUser = RoleUser::query()->create([
        'user_id' => $operator->id,
        'role_id' => $role->id,
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    // Operator can read roles, but cannot create roles (403)
    $this->actingAs($operator, 'admin');
    $this->get(route('admin.role.index'))->assertOk();
    $this->post(route('admin.role.store'), [
        'role_name' => 'forbidden_role',
        'is_active' => true,
    ])->assertForbidden();

    // 1. Deactivating PermissionRole immediately blocks operator (403)
    $permRole->update(['is_active' => false]);
    $this->get(route('admin.role.index'))->assertForbidden();

    // Re-enable PermissionRole -> operator can read again
    $permRole->update(['is_active' => true]);
    $this->get(route('admin.role.index'))->assertOk();

    // 2. Deactivating Permission immediately blocks operator (403)
    $readPerm->update(['is_active' => false]);
    $this->get(route('admin.role.index'))->assertForbidden();

    // Re-enable Permission -> operator can read again
    $readPerm->update(['is_active' => true]);
    $this->get(route('admin.role.index'))->assertOk();

    // 3. Deactivating Role (while user has no other active role) logs user out to login
    $role->update(['is_active' => false]);
    $this->get(route('admin.role.index'))->assertRedirect(route('admin.auth.login'));
    expect(auth('admin')->check())->toBeFalse();

    // Re-enable Role and re-authenticate
    $role->update(['is_active' => true]);
    $this->actingAs($operator, 'admin');
    $this->get(route('admin.role.index'))->assertOk();

    // 4. Revoking RoleUser logs user out to login immediately
    $roleUser->update(['is_active' => false, 'revoked_at' => now()]);
    $this->get(route('admin.role.index'))->assertRedirect(route('admin.auth.login'));
    expect(auth('admin')->check())->toBeFalse();
});

test('superadmin obeys permission_role when permissions are configured', function () {
    $usersRead = Permission::query()->create([
        'permission_name' => 'users.read',
        'resource' => 'users',
        'action' => 'read',
        'is_active' => true,
    ]);
    $usersCreate = Permission::query()->create([
        'permission_name' => 'users.create',
        'resource' => 'users',
        'action' => 'create',
        'is_active' => true,
    ]);

    $readAssignment = PermissionRole::query()->create([
        'role_id' => $this->superadminRole->id,
        'permission_id' => $usersRead->id,
        'is_active' => true,
    ]);
    $createAssignment = PermissionRole::query()->create([
        'role_id' => $this->superadminRole->id,
        'permission_id' => $usersCreate->id,
        'is_active' => true,
    ]);

    $this->get(route('admin.user.index'))->assertOk();
    $this->get(route('admin.user.create'))->assertOk();

    // Deactivating users.read and users.create on superadmin blocks access immediately (403)
    $readAssignment->update(['is_active' => false]);
    $createAssignment->update(['is_active' => false]);

    $this->get(route('admin.user.index'))->assertForbidden();
    $this->get(route('admin.user.create'))->assertForbidden();
});

test('permissions, model registry, routes, and sidebar menus are interconnected end-to-end', function () {
    $this->seed([
        ModelSeeder::class,
        PermissionSeeder::class,
        PermissionRoleSeeder::class,
        TempleMenuSeeder::class,
        RoleMenuPermissionSeeder::class,
    ]);

    // 1. Turning off temple_events.create in permission_role blocks temple-event create/store (global EnsureRoutePermission)
    $eventCreatePerm = Permission::query()->where('resource', 'temple_events')->where('action', 'create')->firstOrFail();
    $eventCreatePr = PermissionRole::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('permission_id', $eventCreatePerm->id)
        ->firstOrFail();

    $this->get(route('admin.temple-event.index'))->assertOk();
    $this->get(route('admin.temple-event.create'))->assertOk();

    $eventCreatePr->update(['is_active' => false]);
    $this->get(route('admin.temple-event.index'))->assertOk();
    $this->get(route('admin.temple-event.create'))->assertForbidden();
    $this->post(route('admin.temple-event.store'), [])->assertForbidden();

    // 2. Turning off users.create hides "Thêm tài khoản" from sidebar navigation while keeping "Danh sách tài khoản"
    $userCreatePerm = Permission::query()->where('resource', 'users')->where('action', 'create')->firstOrFail();
    PermissionRole::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('permission_id', $userCreatePerm->id)
        ->update(['is_active' => false]);
    app(AdminAuthorizationService::class)->clearCaches();

    $this->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation): bool {
                $serialized = (string) json_encode($navigation, JSON_UNESCAPED_UNICODE);

                return str_contains($serialized, 'Danh sách tài khoản')
                    && ! str_contains($serialized, 'Thêm tài khoản');
            })
        );

    // 3. Deactivating temple_events in models registry immediately blocks access and hides menu
    $templeEventsModel = SystemModel::query()->where('table_name', 'temple_events')->firstOrFail();
    $templeEventsModel->update(['is_active' => false]);

    $this->get(route('admin.temple-event.index'))->assertForbidden();
    $this->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation): bool {
                $serialized = (string) json_encode($navigation, JSON_UNESCAPED_UNICODE);

                return ! str_contains($serialized, 'Danh sách sự kiện');
            })
        );

    // Re-activating temple_events in models registry restores access immediately
    $templeEventsModel->update(['is_active' => true]);
    $this->get(route('admin.temple-event.index'))->assertOk();
});

test('core governance permissions, custom admin roles login, superadmin privilege guards, and session revocation work cohesively', function () {
    $this->seed([
        ModelSeeder::class,
        PermissionSeeder::class,
        PermissionRoleSeeder::class,
        TempleMenuSeeder::class,
        RoleMenuPermissionSeeder::class,
    ]);

    // 1. Last active superadmin role-user detail page CAN be viewed, with deleteConfirmation hidden
    $lastSuperAssignment = RoleUser::query()
        ->where('user_id', $this->admin->id)
        ->where('role_id', $this->superadminRole->id)
        ->firstOrFail();

    $this->get(route('admin.role-user.show', ['id' => $lastSuperAssignment->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('item.is_protected_lockout', true)
            ->where('urls.deleteConfirmation', null)
        );

    // 2. Core governance permissions cannot be deactivated or deleted in permissions or on superadmin
    $corePerm = Permission::query()->where('resource', 'permissions')->where('action', 'read')->firstOrFail();
    $this->put(route('admin.permission.update', ['id' => $corePerm->id]), [
        'permission_name' => $corePerm->permission_name,
        'resource' => $corePerm->resource,
        'action' => $corePerm->action,
        'description' => 'Attempt disable core perm',
        'is_active' => false,
    ])->assertSessionHasErrors('is_active');

    $this->delete(route('admin.permission.delete', ['id' => $corePerm->id]))
        ->assertSessionHas('type', 'error');
    expect(Permission::query()->whereKey($corePerm->id)->exists())->toBeTrue();

    $corePermRole = PermissionRole::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('permission_id', $corePerm->id)
        ->firstOrFail();

    $this->put(route('admin.permission-role.update', ['id' => $corePermRole->id]), [
        'role_id' => $this->superadminRole->id,
        'permission_id' => $corePerm->id,
        'is_active' => false,
    ])->assertSessionHas('type', 'error');

    // 3. Case-insensitive role name collision ('SuperAdmin') is rejected
    $this->post(route('admin.role.store'), [
        'role_name' => 'SuperAdmin',
        'is_active' => true,
    ])->assertSessionHasErrors('role_name');

    // 4. Custom role (e.g. monk) granted permissions & menus CAN log in, while public buddhist role with 0 grants CANNOT
    $monkRole = Role::query()->create(['role_name' => 'monk', 'is_active' => true]);
    $faqsRead = Permission::query()->where('resource', 'faqs')->where('action', 'read')->firstOrFail();
    $usersManagePerms = Permission::query()->where('resource', 'users')->pluck('id')->all();
    $rolesManagePerms = Permission::query()->where('resource', 'roles')->pluck('id')->all();

    PermissionRole::query()->create(['role_id' => $monkRole->id, 'permission_id' => $faqsRead->id, 'is_active' => true]);
    foreach ([...$usersManagePerms, ...$rolesManagePerms] as $pid) {
        PermissionRole::query()->create(['role_id' => $monkRole->id, 'permission_id' => (int) $pid, 'is_active' => true]);
    }
    foreach (TempleMenu::query()->whereIn('slug', ['group-workspace', 'admin-dashboard', 'group-system-management', 'users-group', 'users-list', 'roles-group', 'roles-list'])->get() as $m) {
        RoleMenuPermission::query()->create([
            'role_id' => $monkRole->id,
            'menu_id' => $m->id,
            'can_view' => true,
            'is_active' => true,
        ]);
    }

    $monkUser = User::factory()->create([
        'username' => 'monk_editor',
        'email' => 'monk.editor@example.test',
        'password' => Hash::make('MonkPass123!'),
        'is_active' => true,
    ]);
    $monkRoleUser = RoleUser::query()->create([
        'user_id' => $monkUser->id,
        'role_id' => $monkRole->id,
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    $buddhistRole = Role::query()->create(['role_name' => 'buddhist', 'is_active' => true]);
    $publicUser = User::factory()->create([
        'username' => 'public_buddhist',
        'email' => 'public.buddhist@example.test',
        'password' => Hash::make('Buddhist123!'),
        'is_active' => true,
    ]);
    RoleUser::query()->create([
        'user_id' => $publicUser->id,
        'role_id' => $buddhistRole->id,
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    auth('admin')->logout();

    // Public buddhist without admin grants cannot log in
    $this->post(route('admin.auth.login.post'), [
        'email' => $publicUser->email,
        'password' => 'Buddhist123!',
    ])->assertSessionHasErrors('email');
    expect(auth('admin')->check())->toBeFalse();

    // Custom monk role WITH admin grants CAN log in
    $this->post(route('admin.auth.login.post'), [
        'email' => $monkUser->email,
        'password' => 'MonkPass123!',
    ])->assertRedirect(route('admin.dashboard.index'));
    expect(auth('admin')->id())->toBe($monkUser->id);

    // 5. Lower-privileged monk admin CANNOT lock, reset password, delete superadmin, or deactivate their own sole role
    $this->post(route('admin.user.lock', ['id' => $this->admin->id]), [
        'is_active' => false,
        'locked_until' => null,
    ])->assertSessionHas('type', 'error');
    expect($this->admin->fresh()->is_active)->toBeTrue();

    $this->delete(route('admin.user.delete', ['id' => $this->admin->id]))
        ->assertSessionHas('type', 'error');
    expect(User::query()->whereKey($this->admin->id)->exists())->toBeTrue();

    $this->put(route('admin.role.update', ['id' => $monkRole->id]), [
        'role_name' => 'monk',
        'description' => 'Try self deactivate role',
        'is_active' => false,
    ])->assertSessionHas('type', 'error');
    expect($monkRole->fresh()->is_active)->toBeTrue();

    // 6. When superadmin revokes monkUser's role, monkUser's open user_sessions are automatically revoked
    UserSession::withoutEvents(static function () use ($monkUser): void {
        UserSession::query()->updateOrCreate(
            ['id' => 'monk-active-session-id'],
            [
                'user_id' => $monkUser->id,
                'ip_address' => '127.0.0.1',
                'payload' => '',
                'last_activity' => time(),
                'is_suspicious' => false,
                'revoked_at' => null,
            ]
        );
    });

    $monkRoleUser->update(['is_active' => false, 'revoked_at' => now()]);
    expect(UserSession::query()->find('monk-active-session-id')?->revoked_at)->not->toBeNull();
});
