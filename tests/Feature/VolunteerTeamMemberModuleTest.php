<?php

declare(strict_types=1);

use App\Models\Buddhist;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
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
            'permission_name' => "volunteer_team_members.{$action}",
            'display_name' => "Volunteer Team Members {$action}",
            'guard_name' => 'admin',
            'resource' => 'volunteer_team_members',
            'module' => 'volunteer_team_members',
            'action' => $action,
            'is_active' => true,
        ]);
        $this->superadminRole->permissions()->attach($perm->id, ['is_active' => true]);
    }

    $this->admin = User::factory()->create([
        'username' => 'vtm_admin',
        'email' => 'vtm.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
});

test('volunteer team members supports crud, async search, duplicate check, and flash errors', function () {
    $team = VolunteerTeam::create([
        'team_name' => 'Ban Tiếp Tân',
        'slug' => 'ban-tiep-tan',
        'is_active' => true,
    ]);

    $buddhist = Buddhist::factory()->create([
        'full_name' => 'Trần Thanh Tịnh',
        'dharma_name' => 'Thanh Tịnh',
    ]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-team-members.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-team-members.create'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-team-members.selectOptions', ['type' => 'teams', 'search' => 'Tiếp Tân']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $team->id]);

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-team-members.selectOptions', ['type' => 'buddhists', 'search' => 'Thanh Tịnh']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $buddhist->id]);

    // left_at <= joined_at fails with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-team-members.store'), [
            'team_id' => $team->id,
            'buddhist_id' => $buddhist->id,
            'joined_at' => '2026-12-20',
            'left_at' => '2026-12-20',
            'is_active' => true,
        ])
        ->assertSessionHasErrors(['left_at'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-team-members.store'), [
            'team_id' => $team->id,
            'buddhist_id' => $buddhist->id,
            'joined_at' => '2026-12-20',
            'is_active' => true,
        ])
        ->assertRedirect();

    $member = VolunteerTeamMember::query()
        ->where('team_id', $team->id)
        ->where('buddhist_id', $buddhist->id)
        ->firstOrFail();

    // Duplicate member in same team fails with flash error
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-team-members.store'), [
            'team_id' => $team->id,
            'buddhist_id' => $buddhist->id,
            'joined_at' => '2026-12-21',
            'is_active' => true,
        ])
        ->assertSessionHasErrors(['buddhist_id'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-team-members.show', ['id' => $member->id]))
        ->assertOk();

    // Excel export streams a valid .xlsx download
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-team-members.exportExcel', ['search' => 'Thanh Tịnh']))
        ->assertOk()
        ->assertDownload()
        ->assertHeader(
            'content-type',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.volunteer-team-members.update', ['id' => $member->id]), [
            'team_id' => $team->id,
            'buddhist_id' => $buddhist->id,
            'joined_at' => '2026-12-20',
            'left_at' => '2026-12-25',
            'is_active' => false,
        ])
        ->assertRedirect(route('admin.volunteer-team-members.show', ['id' => $member->id]));

    $member->refresh();
    expect($member->is_active)->toBeFalse()
        ->and($member->left_at?->format('Y-m-d'))->toBe('2026-12-25');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-team-members.confirmDelete', ['id' => $member->id]))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.volunteer-team-members.destroy', ['id' => $member->id]))
        ->assertRedirect(route('admin.volunteer-team-members.index'));

    expect(VolunteerTeamMember::query()->whereKey($member->id)->exists())->toBeFalse();
});
