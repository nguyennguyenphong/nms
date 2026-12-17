<?php

use App\Helpers\DateTimeHelper;
use App\Models\Permission;
use App\Models\PermissionRole;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->admin = User::factory()->create([
        'username' => 'setting_admin',
        'email' => 'setting.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->admin, 'admin');
});

test('setting module supports Inertia CRUD, typed validation, encryption masking, and soft-delete restore', function () {
    $this->get(route('admin.setting.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/setting/index')
            ->where('totalSettings', 0)
            ->where('filters.sortBy', 'updatedAt')
        );

    $this->get(route('admin.setting.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/setting/create'));

    // Value is required on create
    $this->post(route('admin.setting.store'), [
        'key_name' => 'site_title',
        'group_name' => 'general',
        'type' => 'text',
        'value' => '',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('value');

    // Typed validation rejects invalid integer and invalid JSON
    $this->post(route('admin.setting.store'), [
        'key_name' => 'max_upload_mb',
        'group_name' => 'general',
        'type' => 'integer',
        'value' => 'not-a-number',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('value');

    $this->post(route('admin.setting.store'), [
        'key_name' => 'social_links',
        'group_name' => 'general',
        'type' => 'json',
        'value' => '{invalid-json',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('value');

    // Create encrypted setting
    $this->post(route('admin.setting.store'), [
        'key_name' => 'smtp_api_secret',
        'group_name' => 'email',
        'type' => 'text',
        'value' => 'super-secret-token-123',
        'description' => 'SMTP API secret',
        'is_encrypted' => true,
    ])->assertRedirect();

    $secretSetting = Setting::query()->where('key_name', 'smtp_api_secret')->firstOrFail();
    expect($secretSetting->is_encrypted)->toBeTrue()
        ->and($secretSetting->value)->toBe('super-secret-token-123')
        ->and($secretSetting->getRawOriginal('value'))->not->toBe('super-secret-token-123');

    // Encrypted value is masked on index and never exposed on show
    $this->get(route('admin.setting.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('totalSettings', 1)
            ->where('encryptedSettings', 1)
            ->where('settings.data.0.value', '')
            ->where('settings.data.0.has_secret', true)
        );

    $this->get(route('admin.setting.show', ['id' => $secretSetting->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/setting/show')
            ->where('item.value', '')
            ->where('item.has_secret', true)
        );

    // Updating description while leaving encrypted value blank preserves existing secret
    $this->put(route('admin.setting.update', ['id' => $secretSetting->id]), [
        'key_name' => 'smtp_api_secret',
        'group_name' => 'email',
        'type' => 'text',
        'value' => '',
        'description' => 'Updated SMTP API secret',
        'is_encrypted' => true,
    ])->assertRedirect(route('admin.setting.show', ['id' => $secretSetting->id]))
        ->assertSessionHas('type', 'success');

    $secretSetting->refresh();
    expect($secretSetting->value)->toBe('super-secret-token-123')
        ->and($secretSetting->description)->toBe('Updated SMTP API secret');

    // Soft delete and restore on re-create
    $this->get(route('admin.setting.confirmDelete', ['id' => $secretSetting->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/setting/delete'));

    $this->delete(route('admin.setting.delete', ['id' => $secretSetting->id]))
        ->assertRedirect(route('admin.setting.index'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('settings', ['id' => $secretSetting->id]);

    $this->post(route('admin.setting.store'), [
        'key_name' => 'smtp_api_secret',
        'group_name' => 'email',
        'type' => 'text',
        'value' => 'restored-secret-456',
        'is_encrypted' => true,
    ])->assertRedirect(route('admin.setting.show', ['id' => $secretSetting->id]));

    $secretSetting->refresh();
    expect($secretSetting->deleted_at)->toBeNull()
        ->and($secretSetting->value)->toBe('restored-secret-456');
});

test('setting module enforces settings permissions', function () {
    $readPerm = Permission::query()->create([
        'permission_name' => 'settings.read',
        'resource' => 'settings',
        'action' => 'read',
        'is_active' => true,
    ]);
    $role = Role::query()->create([
        'role_name' => 'setting_viewer',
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
    $this->get(route('admin.setting.index'))->assertOk();
    $this->get(route('admin.setting.create'))->assertForbidden();
});

test('setting module supports select options, color validation, seeder defaults, and public runtime sharing', function () {
    // Select requires options and value inside options
    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_family',
        'group_name' => 'appearance',
        'type' => 'select',
        'options' => [],
        'value' => 'Helvetica',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('options');

    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_family',
        'group_name' => 'appearance',
        'type' => 'select',
        'options' => [
            ['value' => 'Helvetica', 'label' => 'Helvetica'],
            ['value' => 'Arial', 'label' => 'Arial'],
        ],
        'value' => 'InvalidFont',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('value');

    // Select cannot be encrypted
    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_family',
        'group_name' => 'appearance',
        'type' => 'select',
        'options' => [
            ['value' => 'Helvetica', 'label' => 'Helvetica'],
        ],
        'value' => 'Helvetica',
        'is_encrypted' => true,
    ])->assertSessionHasErrors('is_encrypted');

    // Valid select creation
    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_family',
        'group_name' => 'appearance',
        'type' => 'select',
        'options' => [
            ['value' => 'Helvetica', 'label' => 'Helvetica'],
            ['value' => 'Arial', 'label' => 'Arial'],
        ],
        'value' => 'Helvetica',
        'is_encrypted' => false,
    ])->assertRedirect();

    // Color validation rejects invalid hex and accepts valid hex
    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_color',
        'group_name' => 'appearance',
        'type' => 'color',
        'value' => 'not-a-color',
        'is_encrypted' => false,
    ])->assertSessionHasErrors('value');

    $this->post(route('admin.setting.store'), [
        'key_name' => 'font_color',
        'group_name' => 'appearance',
        'type' => 'color',
        'value' => '#7c2d12',
        'is_encrypted' => false,
    ])->assertRedirect();

    // Seeder adds missing defaults without overwriting customized font_family/font_color
    $this->seed(SettingSeeder::class);
    expect(Setting::query()->where('key_name', 'font_family')->firstOrFail()->value)->toBe('Helvetica');
    expect(Setting::query()->where('key_name', 'font_color')->firstOrFail()->value)->toBe('#7c2d12');
    expect(Setting::query()->where('key_name', 'timezone')->firstOrFail()->value)->toBe('Asia/Ho_Chi_Minh');
    expect(Setting::query()->where('key_name', 'date_format')->firstOrFail()->value)->toBe('d/m/Y');
    expect(Setting::query()->where('key_name', 'currency')->firstOrFail()->value)->toBe('VND');

    // Public settings are shared via Inertia without exposing encrypted keys
    $this->get(route('admin.setting.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('systemSettings.appearance.font_family', 'Helvetica')
            ->where('systemSettings.appearance.font_color', '#7c2d12')
            ->where('systemSettings.general.timezone', 'Asia/Ho_Chi_Minh')
            ->where('systemSettings.general.date_format', 'd/m/Y')
            ->where('systemSettings.general.currency', 'VND')
        );

    // DateTimeHelper respects configured date_format and timezone, and updates immediately when changed
    $sampleUtc = Carbon::parse('2026-12-17 00:30:00', 'UTC');
    expect(DateTimeHelper::formatDate($sampleUtc))->toBe('17/12/2026');
    expect(DateTimeHelper::formatDateTime($sampleUtc))->toBe('17/12/2026 07:30:00');

    $dateFormatSetting = Setting::query()->where('key_name', 'date_format')->firstOrFail();
    $this->put(route('admin.setting.update', ['id' => $dateFormatSetting->id]), [
        'key_name' => 'date_format',
        'group_name' => 'general',
        'type' => 'select',
        'options' => $dateFormatSetting->options,
        'value' => 'Y/m/d',
        'is_encrypted' => false,
    ])->assertRedirect();

    expect(DateTimeHelper::formatDate($sampleUtc))->toBe('2026/12/17');
    expect(DateTimeHelper::formatDateTime($sampleUtc))->toBe('2026/12/17 07:30:00');
});
