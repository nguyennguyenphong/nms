<?php

use App\Models\Monastic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    $this->linkedUser = User::factory()->create();
    $this->actingAs($this->admin, 'admin');
    Storage::fake('public');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'user_id' => $this->linkedUser->id,
        'dharma_name' => 'Thích Minh Tâm',
        'full_name' => 'Nguyễn Văn A',
        'gender' => 'male',
        'rank_title' => 'Đại đức',
        'ordination_date' => now()->subYears(10)->toDateString(),
        'precept_date' => now()->subYears(5)->toDateString(),
        'role_at_temple' => 'Tri sự',
        'biography' => 'Quá trình tu học và phụng sự Tam Bảo.',
        'avatar' => UploadedFile::fake()->image('monastic.jpg'),
        'is_current' => true,
        'is_published' => true,
        'display_order' => 1,
    ], $overrides);

    $this->createMonastic = fn (array $overrides = []) => Monastic::query()->create(array_merge([
        'dharma_name' => 'Thích Minh Tâm',
        'full_name' => 'Nguyễn Văn A',
        'gender' => 'male',
        'rank_title' => 'Đại đức',
        'ordination_date' => now()->subYears(10)->toDateString(),
        'precept_date' => now()->subYears(5)->toDateString(),
        'role_at_temple' => 'Tri sự',
        'biography' => 'Quá trình tu học.',
        'is_current' => true,
        'is_published' => true,
        'display_order' => 1,
        'created_by' => $this->admin->id,
        'updated_by' => $this->admin->id,
    ], $overrides));
});

test('admin monastic index, create, and detail screens render Inertia pages', function () {
    $this->get(route('admin.monastic.index'))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/monastic/index')
            ->has('monastics.data')
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
        );

    $this->get(route('admin.monastic.create'))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/monastic/create')
            ->has('users')
            ->has('genders')
        );

    $monastic = ($this->createMonastic)();
    $this->get(route('admin.monastic.detail', $monastic->id))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/monastic/show')
            ->where('item.id', $monastic->id)
            ->where('item.dharma_name', $monastic->dharma_name)
        );
});

test('store validates and saves monastic profile and avatar', function () {
    $response = $this->post(route('admin.monastic.store'), ($this->validPayload)());

    $monastic = Monastic::query()->firstOrFail();
    $response->assertRedirect(route('admin.monastic.detail', $monastic->id));
    $avatarPath = $monastic->avatar;

    expect($monastic->dharma_name)->toBe('Thích Minh Tâm')
        ->and($avatarPath)->toStartWith('storage/'.now()->format('Y/m/d').'/monastic-')
        ->and(pathinfo($avatarPath, PATHINFO_EXTENSION))->toBe('jpg')
        ->and(Storage::disk('public')->exists(str_replace('storage/', '', $avatarPath)))->toBeTrue();
});

test('store requires linked user account and rejects missing user_id', function () {
    $this->post(route('admin.monastic.store'), ($this->validPayload)([
        'user_id' => null,
    ]))->assertSessionHasErrors(['user_id']);

    expect(Monastic::query()->count())->toBe(0);
});

test('user search endpoint returns bounded results and marks already linked users disabled', function () {
    $availableUser = User::factory()->create([
        'username' => 'searchable_monk_01',
        'email' => 'searchable01@example.test',
    ]);
    $alreadyLinkedUser = User::factory()->create([
        'username' => 'searchable_monk_02',
        'email' => 'searchable02@example.test',
    ]);
    $monastic = ($this->createMonastic)(['user_id' => $alreadyLinkedUser->id]);

    $this->getJson(route('admin.monastic.users.search', ['search' => 'searchable_monk']))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.value', (string) $availableUser->id)
        ->assertJsonMissingPath('data.0.disabled')
        ->assertJsonPath('data.1.value', (string) $alreadyLinkedUser->id)
        ->assertJsonPath('data.1.disabled', true);

    $this->getJson(route('admin.monastic.users.search', [
        'search' => 'searchable_monk',
        'excludeMonasticId' => $monastic->id,
    ]))
        ->assertOk()
        ->assertJsonPath('data.1.value', (string) $alreadyLinkedUser->id)
        ->assertJsonMissingPath('data.1.disabled');
});

test('linked user can only be assigned to one monastic profile', function () {
    $user = User::factory()->create();
    ($this->createMonastic)(['user_id' => $user->id]);

    $this->post(route('admin.monastic.store'), ($this->validPayload)([
        'dharma_name' => 'Thích Minh Đức',
        'user_id' => $user->id,
    ]))->assertSessionHasErrors(['user_id']);

    expect(Monastic::query()->count())->toBe(1);
});

test('update may retain the user already linked to the same monastic', function () {
    $user = User::factory()->create();
    $monastic = ($this->createMonastic)(['user_id' => $user->id]);

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'user_id' => $user->id,
        'dharma_name' => 'Thích Minh Tâm cập nhật',
    ]))->assertRedirect();

    expect($monastic->fresh()->user_id)->toBe($user->id);
});

test('store rejects invalid gender, chronology, and avatar file types', function () {
    $this->post(route('admin.monastic.store'), ($this->validPayload)([
        'gender' => 'unknown',
        'ordination_date' => now()->subYears(5)->toDateString(),
        'precept_date' => now()->subYears(10)->toDateString(),
        'avatar' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
    ]))->assertSessionHasErrors(['gender', 'precept_date', 'avatar']);

    expect(Monastic::query()->count())->toBe(0);
});

test('update preserves identical avatar, replaces changed avatar, removes avatar, and keeps it when omitted', function () {
    $oldUpload = UploadedFile::fake()->image('original.jpg');
    $oldPath = $oldUpload->store('monastics', 'public');
    $disk = Storage::disk('public');
    $disk->put($oldPath, file_get_contents($oldUpload->getRealPath()));

    $monastic = ($this->createMonastic)(['avatar' => $oldPath]);

    $sameUpload = UploadedFile::fake()->image('same.jpg');
    $disk->put($oldPath, file_get_contents($sameUpload->getRealPath()));

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'avatar' => $sameUpload,
        'dharma_name' => 'Thích Minh Tâm mới',
    ]))->assertRedirect();

    expect($monastic->fresh()->avatar)->toBe($oldPath)
        ->and($disk->exists($oldPath))->toBeTrue();

    $replacement = UploadedFile::fake()->image('replacement.webp');
    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'avatar' => $replacement,
        'dharma_name' => 'Thích Minh Tâm thay đổi',
    ]))->assertRedirect();

    $monastic->refresh();
    $replacementPath = $monastic->avatar;

    expect($replacementPath)->not->toBe($oldPath)
        ->and($disk->exists(str_replace('storage/', '', $replacementPath)))->toBeTrue()
        ->and($disk->exists($oldPath))->toBeFalse();

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'avatar' => null,
        'remove_avatar' => true,
        'dharma_name' => 'Thích Minh Tâm đã cập nhật',
    ]))->assertRedirect();

    expect($monastic->fresh()->avatar)->toBeNull()
        ->and($disk->exists(str_replace('storage/', '', $replacementPath)))->toBeFalse();
});

test('update leaves an existing avatar unchanged when no replacement or removal is requested', function () {
    $path = UploadedFile::fake()->image('kept.jpg')->store('monastics', 'public');
    $monastic = ($this->createMonastic)(['avatar' => $path]);

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'avatar' => null,
        'dharma_name' => 'Thích Minh Tâm được sửa',
    ]))->assertRedirect();

    expect($monastic->fresh()->avatar)->toBe($path)
        ->and(Storage::disk('public')->exists($path))->toBeTrue();
});

test('public directory shows only published monastics currently residing at the temple', function () {
    ($this->createMonastic)(['dharma_name' => 'Đang cư trú', 'is_current' => true, 'is_published' => true]);
    ($this->createMonastic)(['dharma_name' => 'Đã chuyển đi', 'is_current' => false, 'is_published' => true]);
    ($this->createMonastic)(['dharma_name' => 'Chưa công khai', 'is_current' => true, 'is_published' => false]);

    $this->get(route('monastic.index'))->assertOk()
        ->assertSee('Đang cư trú')
        ->assertDontSee('Đã chuyển đi')
        ->assertDontSee('Chưa công khai');
})->group('legacy-blade');

test('admin list search and pagination use validated query values', function () {
    ($this->createMonastic)(['dharma_name' => 'Thích Tịnh Không']);
    ($this->createMonastic)(['dharma_name' => 'Thích Minh Giác']);

    $this->get(route('admin.monastic.index', [
        'search' => 'Tịnh Không',
        'per_page' => 25,
        'sort_by' => 'dharma_name',
        'sort_dir' => 'desc',
    ]))->assertOk()
        ->assertSee('Thích Tịnh Không')
        ->assertDontSee('Thích Minh Giác');

    $this->get(route('admin.monastic.index', [
        'search' => 'Không có kết quả',
        'per_page' => '999999',
        'sort_by' => 'unknown_column',
    ]))->assertOk();
})->group('legacy-blade');

test('admin monastic datatable returns the shared JSON payload with filtered totals', function () {
    $matched = ($this->createMonastic)(['dharma_name' => 'Thích Tịnh Không']);
    ($this->createMonastic)(['dharma_name' => 'Thích Minh Giác']);

    $this->get(route('admin.monastic.index', [
        'format' => 'json',
        'search' => 'Tịnh Không',
        'per_page' => 1,
        'sort_by' => 'dharma_name',
        'sort_dir' => 'desc',
    ]))->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('recordsTotal', 2)
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('meta.per_page', 1)
        ->assertJsonPath('data.0.id', $matched->id)
        ->assertJsonPath('data.0.dharma_name', 'Thích Tịnh Không');

    $this->get(route('admin.monastic.index', [
        'format' => 'json',
        'search' => 'Thích',
        'per_page' => 1,
        'page' => 2,
        'sort_by' => 'dharma_name',
        'sort_dir' => 'asc',
    ]))->assertOk()
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('recordsFiltered', 2)
        ->assertJsonPath('data.0.id', $matched->id);
});

test('datatable status aliases do not match unrelated gender or publication statuses', function () {
    ($this->createMonastic)([
        'dharma_name' => 'Thích Minh Tâm',
        'full_name' => 'Trần Minh',
        'gender' => 'male',
        'is_published' => true,
    ]);
    ($this->createMonastic)([
        'dharma_name' => 'Thích Khánh',
        'full_name' => 'Trần Minh',
        'gender' => 'female',
        'is_published' => false,
    ]);
    $matchingName = ($this->createMonastic)([
        'dharma_name' => 'Thích An Lạc',
        'full_name' => 'Trần Minh',
        'gender' => 'male',
        'is_published' => true,
    ]);

    $this->get(route('admin.monastic.index', ['format' => 'json', 'search' => 'female']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.gender', 'female');

    $this->get(route('admin.monastic.index', ['format' => 'json', 'search' => 'Thích An Lạc']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matchingName->id);
});

test('delete confirmation renders Inertia page and deletion soft archives the profile', function () {
    $monastic = ($this->createMonastic)();

    $this->get(route('admin.monastic.confirmDelete', $monastic->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/monastic/delete')
            ->where('item.id', $monastic->id)
        );

    $this->delete(route('admin.monastic.delete', $monastic->id))
        ->assertRedirect(route('admin.monastic.index'));

    expect(Monastic::query()->find($monastic->id))->toBeNull()
        ->and(Monastic::withTrashed()->find($monastic->id))->not->toBeNull();
});

test('selecting a replacement avatar takes precedence over the remove flag', function () {
    $oldPath = UploadedFile::fake()->image('current.jpg', 240, 240)->store('monastics', 'public');
    $monastic = ($this->createMonastic)(['avatar' => $oldPath]);
    $newAvatar = UploadedFile::fake()->image('replacement.jpg', 320, 180);

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'avatar' => $newAvatar,
        'remove_avatar' => true,
        'dharma_name' => 'Thích Minh Tâm thay ảnh',
    ]))->assertRedirect();

    $monastic->refresh();

    expect($monastic->avatar)->not->toBe($oldPath)
        ->and(Storage::disk('public')->exists(str_replace('storage/', '', $monastic->avatar)))->toBeTrue()
        ->and(Storage::disk('public')->exists($oldPath))->toBeFalse();
});

test('store and update persist all monastic model columns and increment version', function () {
    $storeResponse = $this->post(route('admin.monastic.store'), ($this->validPayload)([
        'han_nom_name' => '釋明心',
        'lineage_sect' => 'Lâm Tế Chánh Tông',
        'teacher_name' => 'Hòa thượng Thích Minh Đức',
        'is_deceased' => true,
        'date_of_death' => 2020,
        'education_level' => 'Tiến sĩ Phật học',
    ]));

    $monastic = Monastic::query()->firstOrFail();
    $storeResponse->assertRedirect(route('admin.monastic.detail', $monastic->id));

    expect($monastic->version)->toBe(1)
        ->and($monastic->han_nom_name)->toBe('釋明心')
        ->and($monastic->lineage_sect)->toBe('Lâm Tế Chánh Tông')
        ->and($monastic->teacher_name)->toBe('Hòa thượng Thích Minh Đức')
        ->and($monastic->is_deceased)->toBeTrue()
        ->and($monastic->date_of_death)->toBe(2020)
        ->and($monastic->education_level)->toBe('Tiến sĩ Phật học');

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'version' => 1,
        'han_nom_name' => '釋明心 (Cập nhật)',
        'lineage_sect' => 'Tào Động',
        'teacher_name' => 'Hòa thượng Bổn Sư',
        'is_deceased' => false,
        'date_of_death' => 2020,
        'education_level' => 'Thạc sĩ Phật học',
    ]))->assertRedirect();

    $monastic->refresh();

    expect($monastic->version)->toBe(2)
        ->and($monastic->han_nom_name)->toBe('釋明心 (Cập nhật)')
        ->and($monastic->lineage_sect)->toBe('Tào Động')
        ->and($monastic->teacher_name)->toBe('Hòa thượng Bổn Sư')
        ->and($monastic->is_deceased)->toBeFalse()
        ->and($monastic->date_of_death)->toBeNull()
        ->and($monastic->education_level)->toBe('Thạc sĩ Phật học');
});

test('update rejects stale version for optimistic locking', function () {
    $monastic = ($this->createMonastic)(['version' => 2]);

    $this->put(route('admin.monastic.update', $monastic->id), ($this->validPayload)([
        'version' => 1,
        'dharma_name' => 'Thích Minh Tâm bị ghi đè',
    ]))->assertRedirect()
        ->assertSessionHas('type', 'error');

    expect($monastic->fresh()->dharma_name)->toBe('Thích Minh Tâm')
        ->and($monastic->fresh()->version)->toBe(2);
});

test('datatable search and public view support extended monastic fields and factory works', function () {
    $monastic = Monastic::factory()->create([
        'dharma_name' => 'Thích Trí Tịnh',
        'han_nom_name' => '釋智淨',
        'lineage_sect' => 'Liên Tông',
        'teacher_name' => 'Tổ Sư Ấn Quang',
        'education_level' => 'Cao đẳng Phật học',
        'is_current' => true,
        'is_published' => true,
        'is_deceased' => true,
        'date_of_death' => 2014,
    ]);

    $this->get(route('admin.monastic.index', ['format' => 'json', 'search' => 'Liên Tông']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $monastic->id)
        ->assertJsonPath('data.0.han_nom_name', '釋智淨')
        ->assertJsonPath('data.0.is_deceased', true)
        ->assertJsonPath('data.0.date_of_death', 2014);

    $this->get(route('monastic.index'))
        ->assertOk()
        ->assertSee('釋智淨')
        ->assertSee('Liên Tông')
        ->assertSee('Tổ Sư Ấn Quang')
        ->assertSee('Cao đẳng Phật học')
        ->assertSee('Năm 2014');
})->group('legacy-blade');
