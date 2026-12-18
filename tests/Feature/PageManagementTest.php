<?php

use App\Models\Page;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'username' => 'pages_admin',
        'email' => 'pages.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->admin, 'admin');
});

test('PageSeeder seeds all 14 standard static pages idempotently', function () {
    $this->seed(PageSeeder::class);
    expect(Page::query()->count())->toBe(14);
    expect(Page::query()->where('is_system', true)->count())->toBe(14);

    // Customize one page and re-seed: existing edits must be preserved
    $privacy = Page::query()->where('slug', 'chinh-sach-bao-mat')->firstOrFail();
    $privacy->update(['version' => '2.1']);

    $this->seed(PageSeeder::class);
    expect(Page::query()->count())->toBe(14);
    expect($privacy->fresh()->version)->toBe('2.1');
});

test('pages module supports Inertia CRUD, system page protection, and soft-delete restore', function () {
    $this->seed(PageSeeder::class);

    $this->get(route('admin.pages.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/pages/index')
            ->where('totalPages', 14)
            ->where('systemPages', 14)
            ->where('filters.sortBy', 'updatedAt')
        );

    $this->get(route('admin.pages.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/pages/create'));

    // System page cannot be deleted and its slug cannot be altered
    $systemPage = Page::query()->where('slug', 'dieu-khoan-su-dung')->firstOrFail();
    $this->get(route('admin.pages.confirmDelete', ['id' => $systemPage->id]))
        ->assertRedirect(route('admin.pages.index'));
    $this->delete(route('admin.pages.destroy', ['id' => $systemPage->id]))
        ->assertRedirect(route('admin.pages.index'));
    expect(Page::query()->whereKey($systemPage->id)->exists())->toBeTrue();

    $this->put(route('admin.pages.update', ['id' => $systemPage->id]), [
        'title' => 'Điều khoản sử dụng cập nhật',
        'slug' => 'tampered-slug',
        'version' => '1.1',
        'content' => '<p>Nội dung điều khoản cập nhật.</p>',
        'is_active' => true,
        'is_system' => false,
    ])->assertRedirect(route('admin.pages.show', ['id' => $systemPage->id]));

    $systemPage->refresh();
    expect($systemPage->slug)->toBe('dieu-khoan-su-dung')
        ->and($systemPage->is_system)->toBeTrue()
        ->and($systemPage->version)->toBe('1.1');

    // Create custom page with auto-generated slug
    $this->post(route('admin.pages.store'), [
        'title' => 'Chính sách hỗ trợ Phật tử',
        'slug' => '',
        'version' => '1.0',
        'content' => '<p>Nội dung hỗ trợ.</p>',
        'meta_title' => 'Hỗ trợ Phật tử',
        'meta_description' => 'Mô tả hỗ trợ',
        'is_active' => true,
        'is_system' => false,
    ])->assertRedirect();

    $customPage = Page::query()->where('slug', 'chinh-sach-ho-tro-phat-tu')->firstOrFail();
    expect($customPage->is_system)->toBeFalse();

    // Custom page can be deleted and restored on re-create
    $this->get(route('admin.pages.confirmDelete', ['id' => $customPage->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/pages/delete'));

    $this->delete(route('admin.pages.destroy', ['id' => $customPage->id]))
        ->assertRedirect(route('admin.pages.index'));
    expect(Page::query()->whereKey($customPage->id)->exists())->toBeFalse();

    $this->post(route('admin.pages.store'), [
        'title' => 'Chính sách hỗ trợ Phật tử v2',
        'slug' => 'chinh-sach-ho-tro-phat-tu',
        'version' => '2.0',
        'content' => '<p>Khôi phục nội dung mới.</p>',
        'is_active' => true,
        'is_system' => false,
    ])->assertRedirect();

    $restored = Page::query()->where('slug', 'chinh-sach-ho-tro-phat-tu')->firstOrFail();
    expect($restored->id)->toBe($customPage->id)
        ->and($restored->version)->toBe('2.0');
});

test('pages module enforces pages permissions', function () {
    $readPerm = Permission::query()->create([
        'permission_name' => 'pages.read',
        'resource' => 'pages',
        'action' => 'read',
        'is_active' => true,
    ]);
    $role = Role::query()->create([
        'role_name' => 'pages_viewer',
        'is_active' => true,
    ]);
    PermissionRole::query()->create([
        'role_id' => $role->id,
        'permission_id' => $readPerm->id,
        'is_active' => true,
    ]);

    $viewer = User::factory()->create(['is_active' => true]);
    $viewer->roles()->attach($role->id, ['assigned_at' => now(), 'is_active' => true]);

    $this->actingAs($viewer, 'admin');
    $this->get(route('admin.pages.index'))->assertOk();
    $this->get(route('admin.pages.create'))->assertForbidden();
});
