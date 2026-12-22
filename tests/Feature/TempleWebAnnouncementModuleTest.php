<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Models\TempleWebAnnouncement;
use App\Models\TempleWebAnnouncementRecipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superadminRole = Role::create([
        'role_name' => 'superadmin',
        'display_name' => 'Super Admin',
        'guard_name' => 'admin',
        'is_system' => true,
        'is_active' => true,
    ]);

    foreach (['read', 'create', 'update', 'delete'] as $action) {
        $perm = Permission::create([
            'permission_name' => "temple_web_announcements.{$action}",
            'display_name' => "Announcements {$action}",
            'guard_name' => 'admin',
            'resource' => 'temple_web_announcements',
            'module' => 'temple_web_announcements',
            'action' => $action,
            'is_active' => true,
        ]);
        $this->superadminRole->permissions()->attach($perm->id, ['is_active' => true]);
    }

    $this->admin = User::factory()->create([
        'username' => 'announcement_admin',
        'email' => 'announcement.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
});

test('admin can create, auto-dispatch, update, manually dispatch, and delete announcement', function () {
    $userA = User::factory()->create(['is_active' => true]);
    $userB = User::factory()->create(['is_active' => true]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.temple-web-announcements.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.temple-web-announcements.create'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.temple-web-announcements.store'), [
            'title' => 'Thông báo Đại lễ Vu Lan 2026',
            'summary' => 'Tóm tắt sự kiện Vu Lan',
            'content' => 'Nội dung chi tiết thông báo Đại lễ Vu Lan.',
            'announcement_type' => 'ceremony',
            'display_channel' => 'all',
            'audience_type' => 'users',
            'target_user_ids' => [$userA->id],
            'action_url' => '/events/vu-lan',
            'deep_link' => 'nms://events/vu-lan',
            'payload' => '{"screen":"EventDetail","eventId":10}',
            'priority' => 'high',
            'is_pinned' => true,
            'auto_dispatch' => true,
            'status' => 'published',
        ])
        ->assertRedirect();

    $announcement = TempleWebAnnouncement::query()->where('slug', 'thong-bao-dai-le-vu-lan-2026')->firstOrFail();

    expect($announcement->dispatched_at)->not->toBeNull();
    expect(TempleWebAnnouncementRecipient::query()->where('announcement_id', $announcement->id)->pluck('user_id')->all())
        ->toBe([$userA->id]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.temple-web-announcements.show', ['id' => $announcement->id]))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.temple-web-announcements.update', ['id' => $announcement->id]), [
            'title' => 'Thông báo Đại lễ Vu Lan 2026 - Cập nhật',
            'slug' => $announcement->slug,
            'summary' => 'Tóm tắt cập nhật',
            'content' => 'Nội dung cập nhật.',
            'announcement_type' => 'ceremony',
            'display_channel' => 'all',
            'audience_type' => 'users',
            'target_user_ids' => [$userA->id, $userB->id],
            'priority' => 'urgent',
            'is_pinned' => true,
            'auto_dispatch' => true,
            'status' => 'published',
        ])
        ->assertRedirect(route('admin.temple-web-announcements.show', ['id' => $announcement->id]));

    expect(TempleWebAnnouncementRecipient::query()->where('announcement_id', $announcement->id)->count())->toBe(2);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.temple-web-announcements.dispatch', ['id' => $announcement->id]))
        ->assertRedirect(route('admin.temple-web-announcements.show', ['id' => $announcement->id]));

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.temple-web-announcements.destroy', ['id' => $announcement->id]))
        ->assertRedirect(route('admin.temple-web-announcements.index'));

    expect(TempleWebAnnouncement::query()->whereKey($announcement->id)->exists())->toBeFalse();
});

test('user only receives notifications addressed to them and mobile api read/dismiss works', function () {
    $userA = User::factory()->create(['is_active' => true]);
    $userB = User::factory()->create(['is_active' => true]);

    $privateForA = TempleWebAnnouncement::create([
        'title' => 'Thông báo riêng cho User A',
        'slug' => 'thong-bao-rieng-user-a',
        'content' => 'Nội dung riêng tư cho A.',
        'announcement_type' => 'system',
        'display_channel' => 'inbox',
        'audience_type' => 'users',
        'target_user_ids' => [$userA->id],
        'priority' => 'high',
        'status' => 'published',
        'auto_dispatch' => true,
    ]);

    TempleWebAnnouncementRecipient::create([
        'announcement_id' => $privateForA->id,
        'user_id' => $userA->id,
        'delivery_channel' => 'inbox',
        'delivered_at' => now(),
    ]);

    $globalAnnouncement = TempleWebAnnouncement::create([
        'title' => 'Thông báo chung toàn hệ thống',
        'slug' => 'thong-bao-chung-toan-he-thong',
        'content' => 'Thông báo chung cho mọi người dùng.',
        'announcement_type' => 'general',
        'display_channel' => 'all',
        'audience_type' => 'all',
        'priority' => 'normal',
        'is_pinned' => true,
        'status' => 'published',
        'auto_dispatch' => true,
    ]);

    // User A sees both privateForA and auto-synced globalAnnouncement
    $inboxA = $this->actingAs($userA, 'web')
        ->getJson(route('api.v1.me.notifications.index'))
        ->assertOk()
        ->json();

    $titlesA = collect($inboxA['data'])->pluck('title')->all();
    expect($titlesA)->toContain('Thông báo riêng cho User A')
        ->toContain('Thông báo chung toàn hệ thống')
        ->and($inboxA['meta']['unread_count'])->toBe(2);

    // User B ONLY sees globalAnnouncement, NEVER privateForA
    $inboxB = $this->actingAs($userB, 'web')
        ->getJson(route('api.v1.me.notifications.index'))
        ->assertOk()
        ->json();

    $titlesB = collect($inboxB['data'])->pluck('title')->all();
    expect($titlesB)->toContain('Thông báo chung toàn hệ thống')
        ->not->toContain('Thông báo riêng cho User A')
        ->and($inboxB['meta']['unread_count'])->toBe(1);

    // User B cannot mark User A's private notification as read
    $this->actingAs($userB, 'web')
        ->postJson(route('api.v1.me.notifications.read', ['id' => $privateForA->id]))
        ->assertOk()
        ->assertJson(['updated' => false]);

    // User A marks privateForA as read -> unread_count becomes 1
    $this->actingAs($userA, 'web')
        ->postJson(route('api.v1.me.notifications.read', ['id' => $privateForA->id]))
        ->assertOk()
        ->assertJson(['updated' => true, 'unread_count' => 1]);

    // User A dismisses globalAnnouncement -> unread_count becomes 0
    $this->actingAs($userA, 'web')
        ->postJson(route('api.v1.me.notifications.dismiss', ['id' => $globalAnnouncement->id]))
        ->assertOk()
        ->assertJson(['dismissed' => true, 'unread_count' => 0]);

    // Public feed only exposes audience_type = 'all'
    $publicFeed = $this->getJson(route('api.v1.announcements.public'))
        ->assertOk()
        ->json();

    $publicTitles = collect($publicFeed['data'])->pluck('title')->all();
    expect($publicTitles)->toContain('Thông báo chung toàn hệ thống')
        ->not->toContain('Thông báo riêng cho User A');
});

test('audience options endpoint searches roles and users asynchronously', function () {
    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.temple-web-announcements.audienceOptions', ['type' => 'roles', 'search' => 'super']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $this->superadminRole->id]);

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.temple-web-announcements.audienceOptions', ['type' => 'users', 'search' => 'announcement_admin']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $this->admin->id]);
});

test('announcement sanitizes xss content, blocks unsafe action_url, and prunes removed recipients', function () {
    $userA = User::factory()->create(['is_active' => true]);
    $userB = User::factory()->create(['is_active' => true]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.temple-web-announcements.store'), [
            'title' => 'Kiểm tra bảo mật thông báo',
            'content' => '<p>Nội dung an toàn</p><script>alert(1)</script>',
            'announcement_type' => 'system',
            'display_channel' => 'inbox',
            'audience_type' => 'users',
            'target_user_ids' => [$userA->id, $userB->id],
            'action_url' => 'javascript:alert(1)',
            'priority' => 'normal',
            'status' => 'published',
        ])
        ->assertSessionHasErrors(['action_url']);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.temple-web-announcements.store'), [
            'title' => 'Kiểm tra bảo mật thông báo',
            'content' => '<p>Nội dung an toàn</p><script>alert(1)</script>',
            'announcement_type' => 'system',
            'display_channel' => 'inbox',
            'audience_type' => 'users',
            'target_user_ids' => [$userA->id, $userB->id],
            'action_url' => '/notifications/safe-path',
            'priority' => 'normal',
            'status' => 'published',
            'auto_dispatch' => true,
        ])
        ->assertRedirect();

    $announcement = TempleWebAnnouncement::query()->where('slug', 'kiem-tra-bao-mat-thong-bao')->firstOrFail();
    expect($announcement->content)->not->toContain('<script>')
        ->and(TempleWebAnnouncementRecipient::query()->where('announcement_id', $announcement->id)->count())->toBe(2);

    // Removing userB from target_user_ids prunes userB's recipient row
    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.temple-web-announcements.update', ['id' => $announcement->id]), [
            'title' => 'Kiểm tra bảo mật thông báo',
            'slug' => $announcement->slug,
            'content' => '<p>Nội dung an toàn cập nhật</p>',
            'announcement_type' => 'system',
            'display_channel' => 'inbox',
            'audience_type' => 'users',
            'target_user_ids' => [$userA->id],
            'action_url' => '/notifications/safe-path',
            'priority' => 'normal',
            'status' => 'published',
            'auto_dispatch' => true,
        ])
        ->assertRedirect();

    expect(TempleWebAnnouncementRecipient::query()->where('announcement_id', $announcement->id)->pluck('user_id')->all())
        ->toBe([$userA->id]);
});
