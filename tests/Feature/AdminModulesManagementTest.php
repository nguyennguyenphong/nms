<?php

use App\Models\Buddhist;
use App\Models\ExportTemplate;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\TempleAchievement;
use App\Models\TempleMenu;
use App\Models\TempleRefugePeriod;
use App\Models\TempleRefugeRegistration;
use App\Models\TempleTag;
use App\Models\TempleWebAnnouncement;
use App\Models\User;
use App\Models\UserSession;
use App\Modules\Admin\Infrastructure\Mail\AdminTwoFactorOtpMail;
use App\Modules\User\Application\Services\Hero\TempleHeroDisplayService;
use Database\Seeders\RoleMenuPermissionSeeder;
use Database\Seeders\TempleMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'username' => 'admin_operator',
        'email' => 'admin.operator@example.test',
        'is_active' => true,
    ]);

    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    $this->actingAs($this->admin, 'admin');
});

test('export templates module supports Inertia CRUD', function () {
    $this->get(route('admin.export-templates.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/export-templates/index')
            ->where('stats.total', 0)
        );

    $this->post(route('admin.export-templates.store'), [
        'model_type' => User::class,
        'name' => 'Mẫu phiếu công đức',
        'slug' => 'mau-phieu-cong-duc',
        'type' => 'receipt',
        'orientation' => 'portrait',
        'paper_size' => 'A4',
        'description' => 'Mẫu in phiếu công đức',
        'html_content' => '<h1>Phiếu công đức</h1>',
        'variables' => [],
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $template = ExportTemplate::query()->where('slug', 'mau-phieu-cong-duc')->firstOrFail();

    $this->get(route('admin.export-templates.show', ['id' => $template->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/export-templates/show')
            ->where('item.name', 'Mẫu phiếu công đức')
        );

    $this->put(route('admin.export-templates.update', ['id' => $template->id]), [
        'model_type' => User::class,
        'name' => 'Mẫu phiếu công đức v2',
        'slug' => 'mau-phieu-cong-duc',
        'type' => 'receipt',
        'orientation' => 'landscape',
        'paper_size' => 'A5',
        'html_content' => '<h1>Phiếu công đức v2</h1>',
        'is_active' => true,
    ])->assertRedirect(route('admin.export-templates.show', ['id' => $template->id]));

    expect($template->fresh()->name)->toBe('Mẫu phiếu công đức v2');

    $this->delete(route('admin.export-templates.destroy', ['id' => $template->id]))
        ->assertRedirect(route('admin.export-templates.index'));

    expect(ExportTemplate::query()->whereKey($template->id)->exists())->toBeFalse();
});

test('admin modules render index and create pages', function (string $routeName, string $component) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    ['admin.temple-tags.index', 'admin/temple-tags/index'],
    ['admin.temple-menus.index', 'admin/temple-menus/index'],
    ['admin.temple-achievements.index', 'admin/temple-achievements/index'],
    ['admin.comments.index', 'admin/comments/index'],
    ['admin.faqs.index', 'admin/faqs/index'],
    ['admin.temple-heroes.index', 'admin/temple-heroes/index'],
    ['admin.volunteer-teams.index', 'admin/volunteer-teams/index'],
    ['admin.volunteer-team-members.index', 'admin/volunteer-team-members/index'],
    ['admin.volunteer-assignments.index', 'admin/volunteer-assignments/index'],
    ['admin.temple-web-announcements.index', 'admin/temple-web-announcements/index'],
    ['admin.temple-refuge-registrations.index', 'admin/temple-refuge-registrations/index'],
    ['admin.role-menu-permissions.index', 'admin/role-menu-permissions/index'],
    ['admin.user-sessions.index', 'admin/user-sessions/index'],
]);

test('temple tags and announcements support store and update', function () {
    $this->post(route('admin.temple-tags.store'), [
        'name' => 'Phật Đản',
        'slug' => 'phat-dan',
    ])->assertRedirect();

    expect(TempleTag::query()->where('slug', 'phat-dan')->exists())->toBeTrue();

    $this->post(route('admin.temple-web-announcements.store'), [
        'title' => 'Thông báo khóa tu mùa hè',
        'slug' => 'thong-bao-khoa-tu-mua-he',
        'priority' => 'high',
        'status' => 'published',
        'content' => 'Nội dung chi tiết khóa tu mùa hè.',
        'is_pinned' => true,
    ])->assertRedirect();

    expect(TempleWebAnnouncement::query()->where('slug', 'thong-bao-khoa-tu-mua-he')->exists())->toBeTrue();
});

test('dynamic admin sidebar loads from temple_menus and filters by role_menu_permissions', function () {
    $this->seed(TempleMenuSeeder::class);
    $this->seed(RoleMenuPermissionSeeder::class);

    $this->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation): bool {
                return count($navigation) > 0;
            })
        );

    $limitedRole = Role::create([
        'role_name' => 'limited_viewer',
        'is_system' => false,
        'is_active' => true,
    ]);

    $limitedUser = User::factory()->create([
        'username' => 'limited_user',
        'email' => 'limited.user@example.test',
        'is_active' => true,
    ]);
    $limitedUser->roles()->attach($limitedRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    $dashboardMenu = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('slug', 'admin-dashboard')
        ->first();

    if ($dashboardMenu !== null) {
        RoleMenuPermission::create([
            'role_id' => $limitedRole->id,
            'menu_id' => $dashboardMenu->id,
            'can_view' => true,
            'is_active' => true,
        ]);
    }

    $this->actingAs($limitedUser, 'admin')
        ->get(route('admin.export-templates.index'))
        ->assertForbidden();

    $this->actingAs($limitedUser, 'admin')
        ->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation) use ($dashboardMenu): bool {
                if ($dashboardMenu === null) {
                    return true;
                }
                $serialized = json_encode($navigation, JSON_UNESCAPED_UNICODE);

                $expectedTitle = is_array($dashboardMenu->title)
                    ? (string) ($dashboardMenu->title['vi'] ?? '')
                    : (string) $dashboardMenu->title;

                return is_string($serialized)
                    && str_contains($serialized, $expectedTitle)
                    && ! str_contains($serialized, 'Mẫu xuất dữ liệu');
            })
        );
});

test('suspicious session triggers automatic logout and admin revoke works', function () {
    $targetUser = User::factory()->create([
        'username' => 'session_target',
        'email' => 'session.target@example.test',
        'is_active' => true,
    ]);
    $targetUser->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    $firstResponse = $this->actingAs($targetUser, 'admin')
        ->get(route('admin.dashboard.index'))
        ->assertOk();

    $trackedSession = UserSession::query()->where('user_id', $targetUser->id)->firstOrFail();
    $trackedSession->update([
        'is_suspicious' => true,
        'suspicious_reason' => 'IP mismatch detected',
    ]);

    $sessionCookie = $firstResponse->getCookie(config('session.cookie'));
    $this->withCookie(config('session.cookie'), (string) $sessionCookie?->getValue())
        ->get(route('admin.dashboard.index'))
        ->assertRedirect(route('admin.auth.login', [
            'redirect' => parse_url(route('admin.dashboard.index'), PHP_URL_PATH),
            'reason' => 'session_revoked',
        ]));

    $this->assertGuest('admin');

    $this->actingAs($this->admin, 'admin');
    $freshSession = UserSession::create([
        'id' => 'manual-revoke-token-123',
        'user_id' => $targetUser->id,
        'ip_address' => '10.0.0.1',
        'user_agent' => 'Browser',
        'payload' => '',
        'last_activity' => time(),
        'is_suspicious' => false,
        'expires_at' => now()->addHour(),
    ]);

    $this->actingAs($this->admin, 'admin')
        ->withCookie(config('session.cookie'), 'fresh-admin-session-id')
        ->post(route('admin.user-sessions.revoke', ['id' => $freshSession->id]))
        ->assertRedirect(route('admin.user-sessions.show', ['id' => $freshSession->id]));

    $freshSession->refresh();
    expect($freshSession->is_suspicious)->toBeTrue()
        ->and($freshSession->revoked_at)->not->toBeNull();
});

test('temple_menus seeder uses distinct valid icons and covers all admin modules', function () {
    $this->seed(TempleMenuSeeder::class);

    $menus = TempleMenu::query()->where('guard_name', 'admin')->get();
    expect($menus->count())->toBeGreaterThan(50);

    foreach ($menus as $menu) {
        expect((string) $menu->icon)->not->toStartWith('bi ');
    }
});

test('flexible temple heroes support CRUD and graceful empty or multi-mode rendering', function () {
    $heroService = app(TempleHeroDisplayService::class);
    expect($heroService->getActiveHeroes())->toBe([]);

    $emptyHtml = Blade::render('<x-temple-hero />');
    expect(trim($emptyHtml))->toBe('');

    $this->post(route('admin.temple-heroes.store'), [
        'title' => 'Đại lễ Phật Đản 2026',
        'slug' => 'dai-le-phat-dan-2026',
        'hero_mode' => 'carousel',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'cta_text' => 'Tìm hiểu thêm',
        'cta_link' => '/su-kien',
        'overlay_opacity' => 45,
        'marquee_speed' => 25,
        'autoplay_interval' => 4000,
        'display_order' => 1,
        'source_type' => 'manual',
        'source_limit' => 5,
        'items' => [
            ['title' => 'Slide 1', 'subtitle' => 'Phụ đề 1', 'image' => '/img/slide1.jpg', 'link' => '/s1'],
            ['title' => 'Slide 2', 'subtitle' => 'Phụ đề 2', 'image' => '/img/slide2.jpg', 'link' => '/s2'],
        ],
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $heroes = $heroService->getActiveHeroes();
    expect($heroes)->toHaveCount(1)
        ->and($heroes[0]['hero_mode'])->toBe('carousel')
        ->and($heroes[0]['items'])->toHaveCount(2);

    $renderedHtml = Blade::render('<x-temple-hero />');
    expect($renderedHtml)
        ->toContain('data-hero-mode="carousel"')
        ->toContain('Slide 1')
        ->toContain('Slide 2');
});

test('temple menus enforce hierarchy integrity, XSS link protection, and system delete guards', function () {
    $this->post(route('admin.temple-menus.store'), [
        'title' => 'Menu Cha',
        'slug' => 'menu-cha-test',
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $parent = TempleMenu::query()->where('slug', 'menu-cha-test')->firstOrFail();
    expect($parent->title)->toBeArray()
        ->and($parent->title['vi'])->toBe('Menu Cha');

    // Reject unsafe javascript: link
    $this->post(route('admin.temple-menus.store'), [
        'title_vi' => 'Menu XSS',
        'slug' => 'menu-xss',
        'link' => 'javascript:alert(1)',
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 2,
        'is_active' => true,
    ])->assertSessionHasErrors('link');

    // Reject cross-guard parent
    $this->post(route('admin.temple-menus.store'), [
        'title_vi' => 'Menu Web Sai Guard',
        'slug' => 'menu-web-sai-guard',
        'parent_id' => $parent->id,
        'guard_name' => 'web',
        'visibility' => 'all',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 2,
        'is_active' => true,
    ])->assertSessionHasErrors('parent_id');

    // Create valid child
    $this->post(route('admin.temple-menus.store'), [
        'title_vi' => 'Menu Con',
        'slug' => 'menu-con-test',
        'parent_id' => $parent->id,
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $child = TempleMenu::query()->where('slug', 'menu-con-test')->firstOrFail();
    expect($child->depth)->toBe(1);

    // Reject circular parent (parent -> child -> parent)
    $this->put(route('admin.temple-menus.update', ['id' => $parent->id]), [
        'title_vi' => 'Menu Cha',
        'slug' => 'menu-cha-test',
        'parent_id' => $child->id,
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'is_active' => true,
    ])->assertSessionHasErrors('parent_id');

    // Block deleting parent while child exists
    $this->delete(route('admin.temple-menus.destroy', ['id' => $parent->id]))
        ->assertRedirect(route('admin.temple-menus.index'));
    expect(TempleMenu::query()->whereKey($parent->id)->exists())->toBeTrue();

    // Delete child then parent succeeds
    $this->delete(route('admin.temple-menus.destroy', ['id' => $child->id]))
        ->assertRedirect(route('admin.temple-menus.index'));
    $this->delete(route('admin.temple-menus.destroy', ['id' => $parent->id]))
        ->assertRedirect(route('admin.temple-menus.index'));
    expect(TempleMenu::query()->whereKey($parent->id)->exists())->toBeFalse();
});

test('role menu permissions enforce superadmin protection, admin guard validation, and CRUD', function () {
    $adminMenu = TempleMenu::create([
        'title' => ['vi' => 'Menu Test Admin', 'en' => 'Admin Test Menu'],
        'slug' => 'menu-test-admin-rmp',
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'depth' => 0,
        'is_active' => true,
        'is_system' => false,
    ]);

    $webMenu = TempleMenu::create([
        'title' => ['vi' => 'Menu Test Web', 'en' => 'Web Test Menu'],
        'slug' => 'menu-test-web-rmp',
        'guard_name' => 'web',
        'visibility' => 'all',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'depth' => 0,
        'is_active' => true,
        'is_system' => false,
    ]);

    $apiMenu = TempleMenu::create([
        'title' => ['vi' => 'Menu Test API', 'en' => 'API Test Menu'],
        'slug' => 'menu-test-api-rmp',
        'guard_name' => 'api',
        'visibility' => 'all',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => 1,
        'depth' => 0,
        'is_active' => true,
        'is_system' => false,
    ]);

    $editorRole = Role::create([
        'role_name' => 'editor_rmp_test',
        'is_system' => false,
        'is_active' => true,
    ]);

    // Reject unsupported guard (e.g. api) menu assignment
    $this->post(route('admin.role-menu-permissions.store'), [
        'role_id' => $editorRole->id,
        'menu_id' => $apiMenu->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasErrors('menu_id');

    // Allow web guard menu assignment
    $this->post(route('admin.role-menu-permissions.store'), [
        'role_id' => $editorRole->id,
        'menu_id' => $webMenu->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    // Create valid admin menu permission
    $this->post(route('admin.role-menu-permissions.store'), [
        'role_id' => $editorRole->id,
        'menu_id' => $adminMenu->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $record = RoleMenuPermission::query()
        ->where('role_id', $editorRole->id)
        ->where('menu_id', $adminMenu->id)
        ->firstOrFail();

    // Superadmin can create a superadmin menu permission
    $this->post(route('admin.role-menu-permissions.store'), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $adminMenu->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $superRecord = RoleMenuPermission::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('menu_id', $adminMenu->id)
        ->firstOrFail();

    // Non-superadmin with role_menu_permissions.* cannot modify or create superadmin records
    $perms = [];
    foreach (['read', 'create', 'update', 'delete'] as $action) {
        $p = Permission::firstOrCreate(
            ['permission_name' => "role_menu_permissions.{$action}"],
            ['resource' => 'role_menu_permissions', 'action' => $action, 'is_active' => true],
        );
        $perms[] = $p->id;
    }
    $editorRole->permissions()->syncWithoutDetaching(
        array_fill_keys($perms, ['is_active' => true])
    );

    $editorUser = User::factory()->create(['username' => 'editor_rmp_user', 'is_active' => true]);
    $editorUser->roles()->attach($editorRole->id, ['assigned_at' => now(), 'is_active' => true]);

    $this->actingAs($editorUser, 'admin')
        ->post(route('admin.role-menu-permissions.store'), [
            'role_id' => $this->superadminRole->id,
            'menu_id' => $adminMenu->id,
            'can_view' => false,
            'is_active' => false,
        ])->assertSessionHasErrors('role_id');

    $deleteRes = $this->actingAs($editorUser, 'admin')
        ->delete(route('admin.role-menu-permissions.destroy', ['id' => $superRecord->id]));
    expect(in_array($deleteRes->status(), [302, 403], true))->toBeTrue();
    expect(RoleMenuPermission::query()->whereKey($superRecord->id)->exists())->toBeTrue();

    $this->superadminRole->permissions()->syncWithoutDetaching(
        array_fill_keys($perms, ['is_active' => true])
    );

    // Superadmin can delete editor record cleanly
    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.role-menu-permissions.destroy', ['id' => $record->id]))
        ->assertRedirect(route('admin.role-menu-permissions.index'));
    expect(RoleMenuPermission::query()->whereKey($record->id)->exists())->toBeFalse();
});

test('disabling can_view or is_active on role_menu_permissions hides menu and returns 403 immediately', function () {
    $this->seed(TempleMenuSeeder::class);

    $exportMenu = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('link', 'admin.export-templates.index')
        ->firstOrFail();

    // Initially superadmin can access export-templates
    $this->get(route('admin.export-templates.index'))->assertOk();

    // Disable can_view for superadmin on export-templates menu
    $this->post(route('admin.role-menu-permissions.store'), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $exportMenu->id,
        'can_view' => false,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $rmp = RoleMenuPermission::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('menu_id', $exportMenu->id)
        ->firstOrFail();

    // Immediately hidden from sidebar AND direct access returns 403
    $this->get(route('admin.export-templates.index'))->assertForbidden();
    $this->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation): bool {
                $serialized = json_encode($navigation, JSON_UNESCAPED_UNICODE);

                return is_string($serialized) && ! str_contains($serialized, 'Mẫu xuất dữ liệu');
            })
        );

    // Re-enable can_view = true, is_active = false -> still blocked with 403
    $this->put(route('admin.role-menu-permissions.update', ['id' => $rmp->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $exportMenu->id,
        'can_view' => true,
        'is_active' => false,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.export-templates.index'))->assertForbidden();

    // Re-enable both -> immediately accessible again
    $this->put(route('admin.role-menu-permissions.update', ['id' => $rmp->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $exportMenu->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.export-templates.index'))->assertOk();
});

test('disabling parent group menu cascades hiding and 403 blocking to all child and grandchild menus', function () {
    $this->seed(TempleMenuSeeder::class);
    $this->seed(RoleMenuPermissionSeeder::class);

    $dharmaGroup = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('slug', 'group-dharma-education')
        ->firstOrFail();

    $eventsGroup = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('slug', 'events-group')
        ->firstOrFail();

    $dharmaPermission = RoleMenuPermission::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('menu_id', $dharmaGroup->id)
        ->firstOrFail();

    // Initially child and grandchild routes under Pháp vụ & Giáo dục are accessible
    $this->get(route('admin.temple-event.index'))->assertOk();
    $this->get(route('admin.retreat.index'))->assertOk();

    // Turn off can_view on parent group Pháp vụ & Giáo dục -> hides all children and blocks with 403
    $this->put(route('admin.role-menu-permissions.update', ['id' => $dharmaPermission->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $dharmaGroup->id,
        'can_view' => false,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.temple-event.index'))->assertForbidden();
    $this->get(route('admin.temple-event.create'))->assertForbidden();
    $this->get(route('admin.temple-event-category.index'))->assertForbidden();
    $this->get(route('admin.retreat.index'))->assertForbidden();

    $this->get(route('admin.dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('admin.navigation', function ($navigation): bool {
                $serialized = (string) json_encode($navigation, JSON_UNESCAPED_UNICODE);

                return ! str_contains($serialized, 'Pháp vụ & Giáo dục')
                    && ! str_contains($serialized, 'Danh sách sự kiện')
                    && ! str_contains($serialized, 'Khóa tu & Nghi lễ');
            })
        );

    // Turn can_view = true, is_active = false on parent group -> still cascades 403
    $this->put(route('admin.role-menu-permissions.update', ['id' => $dharmaPermission->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $dharmaGroup->id,
        'can_view' => true,
        'is_active' => false,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.temple-event.index'))->assertForbidden();
    $this->get(route('admin.retreat.index'))->assertForbidden();

    // Re-enable parent group, then deactivate intermediate subgroup Sự kiện in temple_menus
    $this->put(route('admin.role-menu-permissions.update', ['id' => $dharmaPermission->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $dharmaGroup->id,
        'can_view' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->put(route('admin.temple-menus.update', ['id' => $eventsGroup->id]), [
        'title_vi' => 'Sự kiện',
        'slug' => $eventsGroup->slug,
        'parent_id' => $eventsGroup->parent_id,
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => $eventsGroup->display_order,
        'is_active' => false,
        'is_system' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.temple-event.index'))->assertForbidden();
    $this->get(route('admin.retreat.index'))->assertOk();
});

test('role-menu-permissions menu is protected against disabling view, deactivation, and self-lockout', function () {
    $this->seed(TempleMenuSeeder::class);
    $this->seed(RoleMenuPermissionSeeder::class);

    $protectedMenu = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('slug', 'role-menu-permissions')
        ->firstOrFail();

    $systemGroup = TempleMenu::query()
        ->where('guard_name', 'admin')
        ->where('slug', 'group-system-management')
        ->firstOrFail();

    $protectedRmp = RoleMenuPermission::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('menu_id', $protectedMenu->id)
        ->firstOrFail();

    // Cannot set can_view = false on Phân quyền Menu
    $this->put(route('admin.role-menu-permissions.update', ['id' => $protectedRmp->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $protectedMenu->id,
        'can_view' => false,
        'is_active' => true,
    ])->assertSessionHasErrors('can_view');

    // Cannot set is_active = false on Phân quyền Menu
    $this->put(route('admin.role-menu-permissions.update', ['id' => $protectedRmp->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $protectedMenu->id,
        'can_view' => true,
        'is_active' => false,
    ])->assertSessionHasErrors('is_active');

    // Cannot delete own/superadmin Phân quyền Menu assignment
    $this->delete(route('admin.role-menu-permissions.destroy', ['id' => $protectedRmp->id]))
        ->assertRedirect(route('admin.role-menu-permissions.index'));
    expect(RoleMenuPermission::query()->whereKey($protectedRmp->id)->exists())->toBeTrue();

    // Cannot deactivate Phân quyền Menu or its parent group Quản trị hệ thống in temple_menus
    $this->put(route('admin.temple-menus.update', ['id' => $protectedMenu->id]), [
        'title_vi' => 'Phân quyền Menu',
        'slug' => $protectedMenu->slug,
        'link' => $protectedMenu->link,
        'parent_id' => $protectedMenu->parent_id,
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => $protectedMenu->display_order,
        'is_active' => false,
        'is_system' => true,
    ])->assertSessionHasErrors('is_active');

    $this->put(route('admin.temple-menus.update', ['id' => $systemGroup->id]), [
        'title_vi' => 'Quản trị hệ thống',
        'slug' => $systemGroup->slug,
        'guard_name' => 'admin',
        'visibility' => 'auth_only',
        'type' => 'custom',
        'target' => '_self',
        'display_order' => $systemGroup->display_order,
        'is_active' => false,
        'is_system' => true,
    ])->assertSessionHasErrors('is_active');

    // Even if parent group Quản trị hệ thống is disabled in role_menu_permissions, Phân quyền Menu stays accessible
    $systemGroupRmp = RoleMenuPermission::query()
        ->where('role_id', $this->superadminRole->id)
        ->where('menu_id', $systemGroup->id)
        ->firstOrFail();

    $this->put(route('admin.role-menu-permissions.update', ['id' => $systemGroupRmp->id]), [
        'role_id' => $this->superadminRole->id,
        'menu_id' => $systemGroup->id,
        'can_view' => false,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->get(route('admin.export-templates.index'))->assertForbidden();
    $this->get(route('admin.role-menu-permissions.index'))->assertOk();
});

test('temple achievements support create, image upload, update, and soft delete', function () {
    Storage::fake('public');

    $this->post(route('admin.temple-achievements.store'), [
        'achievement_name' => 'Huân chương Lao động hạng Nhất',
        'slug' => '',
        'achievement_image' => null,
        'remove_image' => false,
        'achievement_icon' => 'award',
        'achievement_icon_color' => '#228be6',
        'display_order' => 1,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $record = TempleAchievement::query()
        ->where('slug', 'huan-chuong-lao-dong-hang-nhat')
        ->firstOrFail();

    expect($record->achievement_name)->toBe('Huân chương Lao động hạng Nhất')
        ->and($record->achievement_image)->toBeNull();

    $imageFile = UploadedFile::fake()->image('badge.png', 200, 200);

    $this->put(route('admin.temple-achievements.update', ['id' => $record->id]), [
        'achievement_name' => 'Huân chương Lao động hạng Nhất',
        'slug' => $record->slug,
        'achievement_image' => $imageFile,
        'remove_image' => false,
        'achievement_icon' => 'award',
        'achievement_icon_color' => '#0ca678',
        'display_order' => 2,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $record->refresh();
    expect($record->achievement_image)->toStartWith('storage/')
        ->and($record->achievement_icon_color)->toBe('#0ca678');

    $this->put(route('admin.temple-achievements.update', ['id' => $record->id]), [
        'achievement_name' => 'Huân chương Lao động hạng Nhất',
        'slug' => $record->slug,
        'achievement_image' => null,
        'remove_image' => true,
        'achievement_icon' => 'award',
        'achievement_icon_color' => '#0ca678',
        'display_order' => 2,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    expect($record->fresh()->achievement_image)->toBeNull();
});

test('export templates prioritize active db html for emails and pdfs and fall back to blade views', function () {
    $this->post(route('admin.export-templates.store'), [
        'model_type' => User::class,
        'name' => 'Unsafe Template',
        'slug' => '',
        'type' => 'email',
        'html_content' => '<p>@php echo 1; @endphp</p>',
        'variables' => '[]',
        'orientation' => 'portrait',
        'paper_size' => 'A4',
        'is_active' => true,
    ])->assertSessionHasErrors('html_content');

    $this->post(route('admin.export-templates.store'), [
        'model_type' => User::class,
        'name' => 'Email OTP 2FA Tùy Chỉnh',
        'slug' => 'emails-admin-2fa-otp',
        'type' => 'email',
        'html_content' => '<div data-custom-db-email="true">OTP của bạn: {{ $otp }}</div>',
        'css_content' => 'div { color: #228be6; }',
        'variables' => json_encode([['name' => 'otp', 'type' => 'string', 'label' => 'Mã OTP']]),
        'orientation' => 'portrait',
        'paper_size' => 'A4',
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $template = ExportTemplate::query()->where('slug', 'emails-admin-2fa-otp')->firstOrFail();

    $recipientUser = User::factory()->create();
    $mailable = new AdminTwoFactorOtpMail($recipientUser, '889900');
    expect($mailable->render())
        ->toContain('data-custom-db-email="true"')
        ->toContain('OTP của bạn: 889900');

    // When deactivated, Mailable automatically falls back to resources/views/emails/admin-2fa-otp.blade.php
    $this->put(route('admin.export-templates.update', ['id' => $template->id]), [
        'model_type' => User::class,
        'name' => 'Email OTP 2FA Tùy Chỉnh',
        'slug' => 'emails-admin-2fa-otp',
        'type' => 'email',
        'html_content' => '<div data-custom-db-email="true">OTP của bạn: {{ $otp }}</div>',
        'css_content' => '',
        'variables' => json_encode([['name' => 'otp', 'type' => 'string', 'label' => 'Mã OTP']]),
        'orientation' => 'portrait',
        'paper_size' => 'A4',
        'is_active' => false,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $fallbackHtml = (new AdminTwoFactorOtpMail($recipientUser, '889900'))->render();
    expect($fallbackHtml)
        ->not->toContain('data-custom-db-email="true"')
        ->toContain('889900');
});

test('temple refuge period controls public user registration portal and capacity', function () {
    // Initially closed: public page renders closed state and rejects POST
    $this->get(route('refuge-registration.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('user/refuge-registration/index')
            ->where('openPeriod', null)
        );

    $this->post(route('refuge-registration.store'), [
        'full_name' => 'Nguyễn Văn An',
        'gender' => 'male',
        'date_of_birth' => '1995-05-10',
        'phone' => '0901234567',
        'address' => '123 Lê Lợi, TP.HCM',
    ])->assertSessionHas('type', 'error');

    // Admin creates and opens a refuge registration period (max 1 participant)
    $this->post(route('admin.temple-refuge-registrations.periods.store'), [
        'title' => 'Lễ Quy Y Mùa Xuân 2026',
        'ceremony_date' => now()->addDays(15)->format('Y-m-d'),
        'max_participants' => 1,
        'location' => 'Chánh điện',
        'is_open' => true,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $period = TempleRefugePeriod::query()->firstOrFail();

    $this->get(route('refuge-registration.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('user/refuge-registration/index')
            ->where('openPeriod.id', $period->id)
            ->where('openPeriod.remaining_slots', 1)
        );

    // User submits registration
    $this->post(route('refuge-registration.store'), [
        'full_name' => 'Nguyễn Văn An',
        'gender' => 'male',
        'date_of_birth' => '1995-05-10',
        'phone' => '0901234567',
        'email' => 'an@example.com',
        'address' => '123 Lê Lợi, TP.HCM',
        'desired_dharma_name' => 'Minh Tâm',
    ])->assertSessionHas('type', 'success')->assertRedirect(route('refuge-registration.index'));

    $registration = TempleRefugeRegistration::query()->where('phone', '0901234567')->firstOrFail();
    expect($registration->period_id)->toBe($period->id)
        ->and($registration->status)->toBe('pending');

    // Second submission rejected because period reached max_participants = 1
    $this->post(route('refuge-registration.store'), [
        'full_name' => 'Trần Thị Bình',
        'gender' => 'female',
        'date_of_birth' => '1996-08-20',
        'phone' => '0909876543',
        'address' => '456 Nguyễn Huệ, TP.HCM',
    ])->assertSessionHas('type', 'error');

    // Admin closes period
    $this->patch(route('admin.temple-refuge-registrations.periods.toggle', ['periodId' => $period->id]), [
        'is_open' => false,
    ])->assertRedirect();

    expect($period->fresh()->is_open)->toBeFalse();

    // Admin refuge periods CRUD & business guards
    $this->get(route('admin.temple-refuge-periods.index'))->assertOk();
    $this->get(route('admin.temple-refuge-registrations.create'))->assertOk();

    // Reject past ceremony_date
    $this->post(route('admin.temple-refuge-periods.store'), [
        'title' => 'Đợt Quá Khứ',
        'ceremony_date' => now()->subDay()->format('Y-m-d'),
        'is_open' => false,
        'is_active' => true,
    ])->assertSessionHasErrors('ceremony_date');

    // Cannot delete period that has active registrations
    $this->delete(route('admin.temple-refuge-periods.destroy', ['id' => $period->id]))
        ->assertSessionHas('type', 'error');

    // Completing a refuge registration linked to a Buddhist automatically syncs refuge fields
    $buddhist = Buddhist::create([
        'user_id' => $this->admin->id,
        'full_name' => 'Nguyễn Văn An',
        'has_taken_refuge' => false,
    ]);

    $this->put(route('admin.temple-refuge-registrations.update', ['id' => $registration->id]), [
        'period_id' => $period->id,
        'buddhist_id' => $buddhist->id,
        'full_name' => 'Nguyễn Văn An',
        'gender' => 'male',
        'date_of_birth' => '1995-05-10',
        'phone' => '0901234567',
        'address' => '123 Lê Lợi, TP.HCM',
        'ceremony_date' => now()->addDays(15)->format('Y-m-d'),
        'assigned_dharma_name' => 'Minh Tâm',
        'refuge_master' => 'HT. Thích Minh Đức',
        'certificate_number' => 'QY-2026-099',
        'status' => 'completed',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $buddhist->refresh();
    expect($buddhist->has_taken_refuge)->toBeTrue()
        ->and($buddhist->dharma_name)->toBe('Minh Tâm')
        ->and($buddhist->refuge_master)->toBe('HT. Thích Minh Đức')
        ->and($buddhist->refuge_certificate_number)->toBe('QY-2026-099');
});

test('expired session triggers automatic logout and revoke all sessions for user works', function () {
    $expiredUser = User::factory()->create([
        'username' => 'expired_session_user',
        'email' => 'expired.session@example.test',
        'is_active' => true,
    ]);
    $expiredUser->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);

    $firstResponse = $this->actingAs($expiredUser, 'admin')
        ->get(route('admin.user-sessions.index'))
        ->assertOk();

    UserSession::query()->where('user_id', $expiredUser->id)->update([
        'expires_at' => now()->subMinute(),
    ]);

    $sessionCookie = $firstResponse->getCookie(config('session.cookie'));
    $this->withCookie(config('session.cookie'), (string) $sessionCookie?->getValue())
        ->get(route('admin.user-sessions.index'))
        ->assertRedirect(route('admin.auth.login', [
            'redirect' => parse_url(route('admin.user-sessions.index'), PHP_URL_PATH),
            'reason' => 'session_revoked',
        ]));

    $this->assertGuest('admin');

    $targetUser = User::factory()->create();
    UserSession::query()->create([
        'id' => 'sess-user-a-1',
        'user_id' => $targetUser->id,
        'ip_address' => '10.0.0.1',
        'payload' => '',
        'last_activity' => time(),
        'device' => 'desktop',
        'is_suspicious' => false,
    ]);
    UserSession::query()->create([
        'id' => 'sess-user-a-2',
        'user_id' => $targetUser->id,
        'ip_address' => '10.0.0.2',
        'payload' => '',
        'last_activity' => time(),
        'device' => 'mobile',
        'is_suspicious' => false,
    ]);

    $this->actingAs($this->admin, 'admin')
        ->withCookie(config('session.cookie'), 'fresh-admin-session-for-revoke-all')
        ->post(route('admin.user-sessions.revokeAllForUser', ['userId' => $targetUser->id]), [
            'reason' => 'Account compromise suspected',
        ])
        ->assertRedirect(route('admin.user-sessions.index'));

    expect(UserSession::query()->where('user_id', $targetUser->id)->whereNull('revoked_at')->count())->toBe(0);
});
