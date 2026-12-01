<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Buddhist creation persists the qualification URL and boolean member status', function () {
    $this->actingAs(User::factory()->create(), 'admin');

    $response = $this->post(route('admin.buddhist.store'), [
        'full_name' => 'Test Buddhist',
        'member_status' => false,
        'url_qualification' => 'https://example.com/qualification.pdf',
    ]);

    $response->assertRedirect(route('admin.buddhist.index'));
    $this->assertDatabaseHas('buddhists', [
        'full_name' => 'Test Buddhist',
        'url_qualification' => 'https://example.com/qualification.pdf',
        'member_status' => false,
    ]);
});
