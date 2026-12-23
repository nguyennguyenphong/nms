<?php

declare(strict_types=1);

use App\Models\Buddhist;
use App\Models\Permission;
use App\Models\Role;
use App\Models\TempleEvent;
use App\Models\TempleEventCategory;
use App\Models\User;
use App\Models\VolunteerAssignment;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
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
            'permission_name' => "volunteer_assignments.{$action}",
            'display_name' => "Volunteer Assignments {$action}",
            'guard_name' => 'admin',
            'resource' => 'volunteer_assignments',
            'module' => 'volunteer_assignments',
            'action' => $action,
            'is_active' => true,
        ]);
        $this->superadminRole->permissions()->attach($perm->id, ['is_active' => true]);
    }

    $this->admin = User::factory()->create([
        'username' => 'va_admin',
        'email' => 'va.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
});

test('volunteer assignments supports crud, async select search, business rules, and flash errors', function () {
    $activeTeam = VolunteerTeam::create([
        'team_name' => 'Ban Hành Đường',
        'slug' => 'ban-hanh-duong',
        'is_active' => true,
    ]);

    $inactiveTeam = VolunteerTeam::create([
        'team_name' => 'Ban Ngừng Hoạt Động',
        'slug' => 'ban-ngung-hoat-dong',
        'is_active' => false,
    ]);

    $category = TempleEventCategory::create([
        'event_category_name' => 'Pháp Hội',
        'slug' => 'phap-hoi',
        'is_active' => true,
    ]);

    $event = TempleEvent::create([
        'event_category_id' => $category->id,
        'title' => 'Đại Lễ Vu Lan',
        'slug' => 'dai-le-vu-lan',
        'description' => 'Mô tả sự kiện Vu Lan',
        'content' => 'Nội dung sự kiện Vu Lan',
        'event_type' => 'ceremony',
        'location' => 'Chánh điện',
        'start_date' => '2026-12-25 08:00:00',
        'end_date' => '2026-12-25 17:00:00',
        'status' => 'published',
    ]);

    $buddhist = Buddhist::factory()->create([
        'full_name' => 'Nguyễn Minh Tâm',
        'dharma_name' => 'Minh Tâm',
    ]);

    $nonMemberBuddhist = Buddhist::factory()->create([
        'full_name' => 'Lê An Lạc',
        'dharma_name' => 'An Lạc',
    ]);

    VolunteerTeamMember::create([
        'team_id' => $activeTeam->id,
        'buddhist_id' => $buddhist->id,
        'joined_at' => '2026-12-20',
        'is_active' => true,
    ]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-assignments.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-assignments.create'))
        ->assertOk();

    // Async selectOptions search for teams, events, and buddhists
    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-assignments.selectOptions', ['type' => 'teams', 'search' => 'Hành']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $activeTeam->id])
        ->assertJsonMissing(['value' => (string) $inactiveTeam->id]);

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-assignments.selectOptions', ['type' => 'events', 'search' => 'Vu Lan']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $event->id]);

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-assignments.selectOptions', ['type' => 'buddhists', 'search' => 'Minh Tâm', 'team_id' => $activeTeam->id]))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $buddhist->id])
        ->assertJsonMissing(['value' => (string) $nonMemberBuddhist->id]);

    // Non-member Buddhist is rejected with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-assignments.store'), [
            'team_id' => $activeTeam->id,
            'event_id' => $event->id,
            'buddhist_id' => $nonMemberBuddhist->id,
            'task_description' => 'Chuẩn bị trai đường buổi sáng',
            'shift_start' => '2026-12-25 07:00:00',
            'shift_end' => '2026-12-25 11:00:00',
            'status' => 'assigned',
        ])
        ->assertSessionHasErrors(['buddhist_id'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    // Inactive team is rejected with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-assignments.store'), [
            'team_id' => $inactiveTeam->id,
            'event_id' => $event->id,
            'buddhist_id' => $buddhist->id,
            'task_description' => 'Chuẩn bị trai đường buổi sáng',
            'shift_start' => '2026-12-25 07:00:00',
            'shift_end' => '2026-12-25 11:00:00',
            'status' => 'assigned',
        ])
        ->assertSessionHasErrors(['team_id'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    // shift_end <= shift_start fails with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-assignments.store'), [
            'team_id' => $activeTeam->id,
            'buddhist_id' => $buddhist->id,
            'task_description' => 'Chuẩn bị trai đường buổi sáng',
            'shift_start' => '2026-12-25 11:00:00',
            'shift_end' => '2026-12-25 09:00:00',
            'status' => 'assigned',
        ])
        ->assertSessionHasErrors(['shift_end'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    // Valid store
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-assignments.store'), [
            'team_id' => $activeTeam->id,
            'event_id' => $event->id,
            'buddhist_id' => $buddhist->id,
            'task_description' => 'Chuẩn bị trai đường buổi sáng',
            'shift_start' => '2026-12-25 07:00:00',
            'shift_end' => '2026-12-25 11:00:00',
            'status' => 'assigned',
        ])
        ->assertRedirect();

    $assignment = VolunteerAssignment::query()
        ->where('team_id', $activeTeam->id)
        ->where('buddhist_id', $buddhist->id)
        ->firstOrFail();

    expect($assignment->slug)->not->toBeEmpty();

    // Overlapping shift for the same Buddhist fails with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-assignments.store'), [
            'team_id' => $activeTeam->id,
            'buddhist_id' => $buddhist->id,
            'task_description' => 'Hỗ trợ tiếp tân buổi sáng',
            'shift_start' => '2026-12-25 09:00:00',
            'shift_end' => '2026-12-25 12:00:00',
            'status' => 'assigned',
        ])
        ->assertSessionHasErrors(['shift_start'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    // Show page
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-assignments.show', ['id' => $assignment->id]))
        ->assertOk();

    // Update assignment
    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.volunteer-assignments.update', ['id' => $assignment->id]), [
            'slug' => $assignment->slug,
            'team_id' => $activeTeam->id,
            'event_id' => $event->id,
            'buddhist_id' => $buddhist->id,
            'task_description' => 'Chuẩn bị trai đường buổi sáng (đã cập nhật)',
            'shift_start' => '2026-12-25 07:00:00',
            'shift_end' => '2026-12-25 11:30:00',
            'status' => 'completed',
        ])
        ->assertRedirect(route('admin.volunteer-assignments.show', ['id' => $assignment->id]));

    $assignment->refresh();
    expect($assignment->status)->toBe('completed')
        ->and($assignment->task_description)->toBe('Chuẩn bị trai đường buổi sáng (đã cập nhật)');

    // Confirm delete & destroy
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-assignments.confirmDelete', ['id' => $assignment->id]))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.volunteer-assignments.destroy', ['id' => $assignment->id]))
        ->assertRedirect(route('admin.volunteer-assignments.index'));

    expect(VolunteerAssignment::query()->whereKey($assignment->id)->exists())->toBeFalse();
});
