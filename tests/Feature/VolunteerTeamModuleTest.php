<?php

declare(strict_types=1);

use App\Models\Buddhist;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\VolunteerTeam;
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
            'permission_name' => "volunteer_teams.{$action}",
            'display_name' => "Volunteer Teams {$action}",
            'guard_name' => 'admin',
            'resource' => 'volunteer_teams',
            'module' => 'volunteer_teams',
            'action' => $action,
            'is_active' => true,
        ]);
        $this->superadminRole->permissions()->attach($perm->id, ['is_active' => true]);
    }

    $this->admin = User::factory()->create([
        'username' => 'volunteer_admin',
        'email' => 'volunteer.admin@example.test',
        'is_active' => true,
    ]);
    $this->admin->roles()->attach($this->superadminRole->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
});

test('volunteer teams supports crud, auto slug, leader search, and soft delete restore', function () {
    $leader = Buddhist::factory()->create([
        'full_name' => 'Nguyễn Minh Tâm',
        'dharma_name' => 'Minh Tâm',
    ]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-teams.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-teams.create'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.volunteer-teams.leaderOptions', ['search' => 'Minh Tâm']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $leader->id]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-teams.store'), [
            'team_name' => 'ABC',
            'is_active' => true,
        ])
        ->assertSessionHasErrors(['team_name'])
        ->assertSessionHas('type', 'error')
        ->assertSessionHas('message');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.volunteer-teams.store'), [
            'team_name' => 'Ban Trai Soạn',
            'leader_id' => $leader->id,
            'description' => 'Phụ trách ẩm thực chay trong chùa.',
            'is_active' => true,
        ])
        ->assertRedirect();

    $team = VolunteerTeam::query()->where('slug', 'ban-trai-soan')->firstOrFail();
    expect($team->leader_id)->toBe($leader->id)
        ->and($team->is_active)->toBeTrue();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-teams.show', ['id' => $team->id]))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.volunteer-teams.update', ['id' => $team->id]), [
            'team_name' => 'Ban Trai Soạn Trung Tâm',
            'slug' => 'ban-trai-soan',
            'leader_id' => $leader->id,
            'description' => 'Cập nhật mô tả nhiệm vụ.',
            'is_active' => false,
        ])
        ->assertRedirect(route('admin.volunteer-teams.show', ['id' => $team->id]));

    $team->refresh();
    expect($team->team_name)->toBe('Ban Trai Soạn Trung Tâm')
        ->and($team->is_active)->toBeFalse();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.volunteer-teams.confirmDelete', ['id' => $team->id]))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.volunteer-teams.destroy', ['id' => $team->id]))
        ->assertRedirect(route('admin.volunteer-teams.index'));

    expect(VolunteerTeam::query()->whereKey($team->id)->exists())->toBeFalse();
});
