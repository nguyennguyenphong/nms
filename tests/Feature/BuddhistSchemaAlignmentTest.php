<?php

use App\Models\Buddhist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
    Storage::fake('public');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'full_name' => 'Nguyễn Văn An',
        'dharma_name' => 'Thiện Tâm',
        'gender' => 'male',
        'date_of_birth' => '1990-05-15',
        'address' => '123 Đường Chùa',
        'city' => 'TP. Hồ Chí Minh',
        'ward' => 'Phường 1',
        'has_taken_refuge' => true,
        'refuge_date' => '2020-01-10',
        'refuge_master' => 'Thượng tọa Thích Minh Đức',
        'refuge_certificate_number' => 'QY-2020-001',
        'occupation' => 'Kỹ sư',
        'education_level' => 'Đại học',
        'volunteer_skills' => ['Hậu cần', 'Âm thanh'],
        'url_qualification' => 'https://example.com/qualification.pdf',
        'member_status' => true,
    ], $overrides);
});

test('buddhist index, create, detail, and delete confirmation render Inertia pages', function () {
    $buddhist = Buddhist::factory()->create([
        'full_name' => 'Trần Thị Bình',
        'dharma_name' => 'Diệu Hạnh',
        'member_status' => true,
    ]);

    $this->get(route('admin.buddhist.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/buddhist/index')
            ->has('buddhists.data', 1)
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
            ->where('totalRecords', 1)
            ->where('totalActive', 1)
        );

    $this->get(route('admin.buddhist.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/buddhist/create')
            ->has('genders', 3)
            ->where('urls.searchUsers', route('admin.buddhist.users.search'))
        );

    $this->get(route('admin.buddhist.detail', ['id' => $buddhist->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/buddhist/show')
            ->where('item.id', $buddhist->id)
            ->where('item.full_name', 'Trần Thị Bình')
        );

    $this->get(route('admin.buddhist.confirmDelete', ['id' => $buddhist->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/buddhist/delete')
            ->where('item.id', $buddhist->id)
        );
});

test('Buddhist creation persists the qualification URL, boolean member status, and redirects to detail', function () {
    $linkedUser = User::factory()->create();

    $response = $this->post(route('admin.buddhist.store'), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'full_name' => 'Test Buddhist',
        'member_status' => false,
        'url_qualification' => 'https://example.com/qualification.pdf',
    ]));

    $buddhist = Buddhist::query()->where('full_name', 'Test Buddhist')->firstOrFail();

    $response->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]))
        ->assertSessionHas('type', 'success');

    expect($buddhist->user_id)->toBe($linkedUser->id)
        ->and($buddhist->gender)->toBe('male')
        ->and($buddhist->city)->toBe('TP. Hồ Chí Minh')
        ->and($buddhist->ward)->toBe('Phường 1')
        ->and($buddhist->refuge_master)->toBe('Thượng tọa Thích Minh Đức')
        ->and($buddhist->volunteer_skills)->toBe(['Hậu cần', 'Âm thanh'])
        ->and($buddhist->url_qualification)->toBe('https://example.com/qualification.pdf')
        ->and($buddhist->member_status)->toBeFalse();

    $this->post(route('admin.buddhist.store'), ($this->validPayload)([
        'full_name' => 'Missing User Buddhist',
    ]))->assertSessionHasErrors(['user_id']);
});

test('buddhist search searches case-insensitively without matching record ID', function () {
    $target = Buddhist::factory()->create([
        'full_name' => 'Lê Minh Quang',
        'dharma_name' => 'Chơn Quang',
    ]);
    Buddhist::factory()->create([
        'full_name' => 'Phạm Thu Hà',
        'dharma_name' => 'Diệu Liên',
    ]);

    // Searching by numeric ID must not match full_name/dharma_name if not contained
    $this->get(route('admin.buddhist.index', ['search' => (string) $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('buddhists.data', 0)
        );

    $this->get(route('admin.buddhist.index', ['search' => 'chơn quang']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('buddhists.data', 1)
            ->where('buddhists.data.0.id', $target->id)
        );
});

test('buddhist update, user search endpoint, and delete work cleanly', function () {
    $linkedUser = User::factory()->create(['username' => 'phattu_an']);
    $availableUser = User::factory()->create(['username' => 'phattu_binh']);

    $this->post(route('admin.buddhist.store'), ($this->validPayload)([
        'user_id' => $linkedUser->id,
    ]))->assertRedirect();

    $buddhist = Buddhist::query()->firstOrFail();

    // Update with no changes -> info flash
    $this->put(route('admin.buddhist.update', ['id' => $buddhist->id]), ($this->validPayload)([
        'user_id' => $linkedUser->id,
    ]))->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]))
        ->assertSessionHas('type', 'info');

    // Update with changes -> success flash
    $this->put(route('admin.buddhist.update', ['id' => $buddhist->id]), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'full_name' => 'Nguyễn Văn An (Cập nhật)',
        'gender' => 'other',
        'volunteer_skills' => ['Truyền thông'],
    ]))->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]))
        ->assertSessionHas('type', 'success');

    expect($buddhist->fresh()->full_name)->toBe('Nguyễn Văn An (Cập nhật)')
        ->and($buddhist->fresh()->gender)->toBe('other')
        ->and($buddhist->fresh()->volunteer_skills)->toBe(['Truyền thông']);

    // Search users excludes linked user when not excluding current buddhist
    $this->getJson(route('admin.buddhist.users.search', ['search' => 'phattu']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $linkedUser->id, 'disabled' => true])
        ->assertJsonFragment(['value' => (string) $availableUser->id]);

    // Delete soft-deletes record and redirects to index
    $this->delete(route('admin.buddhist.delete', ['id' => $buddhist->id]))
        ->assertRedirect(route('admin.buddhist.index'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('buddhists', ['id' => $buddhist->id]);
});

test('has_taken_refuge requires refuge_date and exportRefugeCard generates pdf and updates url_qualification', function () {
    $linkedUser = User::factory()->create();

    // When has_taken_refuge is true, refuge_date is required
    $this->post(route('admin.buddhist.store'), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'has_taken_refuge' => true,
        'refuge_date' => null,
    ]))->assertSessionHasErrors(['refuge_date']);

    // When has_taken_refuge is false, refuge_date is optional and export is blocked
    $this->post(route('admin.buddhist.store'), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'has_taken_refuge' => false,
        'refuge_date' => null,
        'url_qualification' => null,
    ]))->assertRedirect();

    $buddhist = Buddhist::query()->firstOrFail();

    $this->post(route('admin.buddhist.exportRefugeCard', ['id' => $buddhist->id]))
        ->assertRedirect()
        ->assertSessionHas('type', 'error');

    // Update to has_taken_refuge = true + refuge_date, then export PDF
    $this->put(route('admin.buddhist.update', ['id' => $buddhist->id]), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'has_taken_refuge' => true,
        'refuge_date' => '2021-06-15',
        'url_qualification' => null,
    ]))->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]));

    $this->post(route('admin.buddhist.exportRefugeCard', ['id' => $buddhist->id]))
        ->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]))
        ->assertSessionHas('type', 'success');

    $firstPath = $buddhist->fresh()->url_qualification;
    expect($firstPath)->toStartWith('storage/'.now()->format('Y/m/d').'/the-quy-y-')
        ->and($firstPath)->toEndWith('.pdf');

    $firstRelative = str_replace('storage/', '', $firstPath);
    expect(Storage::disk('public')->exists($firstRelative))->toBeTrue();

    // Updating the buddhist profile keeps the generated storage/... path valid
    $this->put(route('admin.buddhist.update', ['id' => $buddhist->id]), ($this->validPayload)([
        'user_id' => $linkedUser->id,
        'has_taken_refuge' => true,
        'refuge_date' => '2021-06-15',
        'url_qualification' => $firstPath,
        'note' => null,
    ]))->assertRedirect(route('admin.buddhist.detail', ['id' => $buddhist->id]));

    // GET export (used by window.open) streams inline PDF and updates url_qualification
    $this->get(route('admin.buddhist.exportRefugeCard', ['id' => $buddhist->id]))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');
});
