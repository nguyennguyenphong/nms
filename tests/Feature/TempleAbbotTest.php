<?php

use App\Models\Monastic;
use App\Models\TempleAbbot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create();
    $this->actingAs($this->admin, 'admin');
    Storage::fake('public');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'dharma_name' => 'Hòa thượng Thích Minh Đức',
        'full_name' => 'Nguyễn Văn Minh',
        'han_nom_name' => '釋明德',
        'date_of_birth' => 1945,
        'ordination_year' => 1965,
        'tenure' => '1990 - 2015',
        'tenure_start_year' => 1990,
        'tenure_end_year' => 2015,
        'is_current' => true,
        'is_published' => true,
        'status' => true,
        'display_order' => 1,
        'avatar' => UploadedFile::fake()->image('abbot.jpg'),
    ], $overrides);

    $this->createAbbot = fn (array $overrides = []) => TempleAbbot::query()->create(array_merge([
        'dharma_name' => 'Hòa thượng Thích Minh Đức',
        'full_name' => 'Nguyễn Văn Minh',
        'date_of_birth' => 1945,
        'ordination_year' => 1965,
        'tenure' => '1990 - 2015',
        'tenure_start_year' => 1990,
        'tenure_end_year' => 2015,
        'is_current' => false,
        'is_published' => true,
        'status' => true,
        'display_order' => 1,
        'created_by' => $this->admin->id,
        'updated_by' => $this->admin->id,
    ], $overrides));
});

test('temple abbot index, create, detail, and delete confirmation render Inertia pages', function () {
    $abbot = ($this->createAbbot)();

    $this->get(route('admin.temple-abbot.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-abbot/index')
            ->has('abbots.data', 1)
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
        );

    $this->get(route('admin.temple-abbot.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-abbot/create')
            ->has('monastics')
        );

    $this->get(route('admin.temple-abbot.detail', ['id' => $abbot->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-abbot/show')
            ->where('item.id', $abbot->id)
            ->where('item.dharma_name', $abbot->dharma_name)
        );

    $this->get(route('admin.temple-abbot.confirmDelete', ['id' => $abbot->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-abbot/delete')
            ->where('item.id', $abbot->id)
        );
});

test('store saves temple abbot with RichEditorUploadService avatar and redirects to detail', function () {
    $response = $this->post(route('admin.temple-abbot.store'), ($this->validPayload)());

    $abbot = TempleAbbot::query()->firstOrFail();
    $response->assertRedirect(route('admin.temple-abbot.detail', ['id' => $abbot->id]))
        ->assertSessionHas('type', 'success');

    expect($abbot->avatar)->toStartWith('storage/'.now()->format('Y/m/d').'/abbot-')
        ->and(Storage::disk('public')->exists(str_replace('storage/', '', $abbot->avatar)))->toBeTrue();
});

test('store validates birth, ordination, death, and tenure year chronology', function () {
    $this->post(route('admin.temple-abbot.store'), ($this->validPayload)([
        'date_of_birth' => 1980,
        'ordination_year' => 1970,
        'tenure_start_year' => 1995,
        'tenure_end_year' => 1990,
    ]))->assertSessionHasErrors(['ordination_year', 'tenure_end_year']);

    expect(TempleAbbot::query()->count())->toBe(0);
});

test('update replaces, removes, and enforces optimistic locking and deletes cleanly', function () {
    $abbot = ($this->createAbbot)(['version' => 1]);
    $newAvatar = UploadedFile::fake()->image('abbot-new.png');

    $this->put(route('admin.temple-abbot.update', ['id' => $abbot->id]), ($this->validPayload)([
        'version' => 1,
        'dharma_name' => 'Hòa thượng Thích Minh Đức (Cập nhật)',
        'avatar' => $newAvatar,
    ]))->assertRedirect(route('admin.temple-abbot.detail', ['id' => $abbot->id]))
        ->assertSessionHas('type', 'success');

    $abbot->refresh();
    $uploadedPath = $abbot->avatar;

    expect($abbot->version)->toBe(2)
        ->and($uploadedPath)->toStartWith('storage/'.now()->format('Y/m/d').'/abbot-new-')
        ->and(Storage::disk('public')->exists(str_replace('storage/', '', $uploadedPath)))->toBeTrue();

    $this->put(route('admin.temple-abbot.update', ['id' => $abbot->id]), ($this->validPayload)([
        'version' => 1,
        'dharma_name' => 'Stale Update',
    ]))->assertRedirect()
        ->assertSessionHas('type', 'error');

    $this->put(route('admin.temple-abbot.update', ['id' => $abbot->id]), ($this->validPayload)([
        'version' => 2,
        'dharma_name' => 'Hòa thượng Thích Minh Đức (Cập nhật)',
        'avatar' => null,
        'remove_avatar' => true,
    ]))->assertRedirect(route('admin.temple-abbot.detail', ['id' => $abbot->id]));

    expect($abbot->fresh()->avatar)->toBeNull()
        ->and(Storage::disk('public')->exists(str_replace('storage/', '', $uploadedPath)))->toBeFalse();

    $this->delete(route('admin.temple-abbot.delete', ['id' => $abbot->id]))
        ->assertRedirect(route('admin.temple-abbot.index'))
        ->assertSessionHas('type', 'success');

    expect(TempleAbbot::query()->find($abbot->id))->toBeNull()
        ->and(TempleAbbot::withTrashed()->find($abbot->id))->not->toBeNull();
});

test('datatable json and monastic search endpoint work without id search', function () {
    $matched = ($this->createAbbot)(['dharma_name' => 'Thích Quảng Độ']);
    ($this->createAbbot)(['dharma_name' => 'Thích Huyền Quang']);

    $this->get(route('admin.temple-abbot.index', [
        'format' => 'json',
        'search' => 'Quảng Độ',
    ]))->assertOk()
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.id', $matched->id);

    $monastic = Monastic::factory()->create([
        'dharma_name' => 'Thích Pháp Hòa',
        'full_name' => 'Nguyễn Văn Hòa',
        'lineage_sect' => 'Lâm Tế',
        'education_level' => 'Tiến sĩ Phật học',
        'is_published' => true,
    ]);

    $this->getJson(route('admin.temple-abbot.monastics.search', ['search' => 'Pháp Hòa']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.value', (string) $monastic->id)
        ->assertJsonPath('data.0.prefill.dharma_name', 'Thích Pháp Hòa')
        ->assertJsonPath('data.0.prefill.full_name', 'Nguyễn Văn Hòa')
        ->assertJsonPath('data.0.prefill.lineage_sect', 'Lâm Tế')
        ->assertJsonPath('data.0.prefill.education', 'Tiến sĩ Phật học');
});
