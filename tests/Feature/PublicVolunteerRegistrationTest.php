<?php

declare(strict_types=1);

use App\Models\Buddhist;
use App\Models\User;
use App\Models\VolunteerTeam;
use App\Models\VolunteerTeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public volunteer registration respects open status, max_members capacity, and duplicate protection', function () {
    $closedTeam = VolunteerTeam::create([
        'team_name' => 'Ban Đóng Đăng Ký',
        'slug' => 'ban-dong-dang-ky',
        'is_active' => true,
        'is_registration_open' => false,
    ]);

    $openTeam = VolunteerTeam::create([
        'team_name' => 'Ban Trai Soạn Mở',
        'slug' => 'ban-trai-soan-mo',
        'is_active' => true,
        'is_registration_open' => true,
        'max_members' => 1,
    ]);

    $this->get(route('volunteer-registration.index'))
        ->assertOk();

    // Closed team cannot receive registrations
    $this->post(route('volunteer-registration.store'), [
        'team_id' => $closedTeam->id,
        'full_name' => 'Nguyễn Văn A',
        'gender' => 'male',
    ])
        ->assertRedirect()
        ->assertSessionHas('type', 'error');

    // Authenticated user registers for open team
    $user = User::factory()->create([
        'username' => 'vol_user_1',
        'email' => 'vol1@example.test',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->post(route('volunteer-registration.store'), [
            'team_id' => $openTeam->id,
            'full_name' => 'Phật tử Diệu Âm',
            'dharma_name' => 'Diệu Âm',
            'gender' => 'female',
            'volunteer_skills' => 'Nấu ăn chay',
        ])
        ->assertRedirect(route('volunteer-registration.index'))
        ->assertSessionHas('type', 'success');

    $buddhist = Buddhist::query()->where('user_id', $user->id)->firstOrFail();
    expect(VolunteerTeamMember::query()
        ->where('team_id', $openTeam->id)
        ->where('buddhist_id', $buddhist->id)
        ->where('is_active', true)
        ->exists())->toBeTrue();

    // Team is now full (max_members = 1), second user is rejected
    $user2 = User::factory()->create([
        'username' => 'vol_user_2',
        'email' => 'vol2@example.test',
        'is_active' => true,
    ]);

    $this->actingAs($user2)
        ->post(route('volunteer-registration.store'), [
            'team_id' => $openTeam->id,
            'full_name' => 'Phật tử Thiện Tâm',
            'gender' => 'male',
        ])
        ->assertRedirect()
        ->assertSessionHas('type', 'error');

    // Increase max_members and verify duplicate registration for same user is blocked
    $openTeam->update(['max_members' => 5]);

    $this->actingAs($user)
        ->post(route('volunteer-registration.store'), [
            'team_id' => $openTeam->id,
            'full_name' => 'Phật tử Diệu Âm',
            'gender' => 'female',
        ])
        ->assertRedirect()
        ->assertSessionHas('type', 'error');
});
