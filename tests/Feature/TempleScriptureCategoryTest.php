<?php

use App\Modules\Common\Presentation\Http\Middleware\HandleInertiaRequests;
use App\Models\ActivityLog;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists temple scripture categories successfully', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'kinh-phap-cu',
        'scripture_category_name' => 'Kinh Pháp Cú',
        'description' => 'Tuyển tập kệ ngôn của Đức Phật',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture-category.index'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture-category/index')
            ->where('categories.data.0.id', $category->id)
            ->where('categories.data.0.scripture_category_name', 'Kinh Pháp Cú')
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('index returns an Inertia response for XMLHttpRequest visits', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'ajax-scripture-category',
        'scripture_category_name' => 'AJAX Scripture Category',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $inertiaVersion = app(HandleInertiaRequests::class)->version(request()) ?? '';

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $inertiaVersion,
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html, application/xhtml+xml',
    ])->get(route('admin.temple-scripture-category.index'));

    $response->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'admin/temple-scripture-category/index')
        ->assertJsonPath('props.categories.data.0.id', $category->id);
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    TempleScriptureCategory::create([
        'slug' => 'kinh-kim-cuong',
        'scripture_category_name' => 'Kinh Kim Cương',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-scripture-category.index', ['format' => 'json']));

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data',
            'meta' => [
                'current_page',
                'per_page',
                'total',
                'last_page',
            ],
            'recordsTotal',
            'recordsFiltered',
        ]);

    $data = $response->json('data');
    expect(count($data))->toBeGreaterThanOrEqual(1);
    expect($data[0])->toHaveKeys([
        'id',
        'scripture_category_name',
        'display_order',
        'is_active',
        'created_at',
        'updated_at',
        'created_at_formatted',
        'updated_at_formatted',
        'detail_url',
    ]);
});

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-scripture-category.create'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture-category/create')
            ->has('parentCategories')
            ->has('urls.index')
            ->has('urls.store')
        );
});

test('store action creates a new temple scripture category and records activity log', function () {
    $parent = TempleScriptureCategory::create([
        'slug' => 'tang-kinh',
        'scripture_category_name' => 'Tạng Kinh',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'parent_id' => $parent->id,
        'scripture_category_name' => 'Kinh Trường Bộ',
        'display_order' => 3,
        'is_active' => true,
    ];

    $response = $this->post(route('admin.temple-scripture-category.store'), $payload);

    $category = TempleScriptureCategory::where('scripture_category_name', 'Kinh Trường Bộ')->first();

    expect($category)->not->toBeNull();
    expect(Str::isUuid($category->id))->toBeFalse();
    expect($category->parent_id)->toBe($parent->id);
    expect($category->slug)->toBe('kinh-truong-bo');
    expect($category->display_order)->toBe(3);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.created'));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-scripture-category.store'), [
        'scripture_category_name' => '',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['scripture_category_name']);
});

test('store action auto-increments display order when not provided', function () {
    TempleScriptureCategory::create([
        'slug' => 'danh-muc-1',
        'scripture_category_name' => 'Danh Mục 1',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $this->post(route('admin.temple-scripture-category.store'), [
        'scripture_category_name' => 'Danh Mục 2 Tự Tăng',
        'display_order' => null,
        'is_active' => true,
    ]);

    $category = TempleScriptureCategory::where('scripture_category_name', 'Danh Mục 2 Tự Tăng')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
});

test('detail page renders successfully for existing scripture category', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'kinh-di-da',
        'scripture_category_name' => 'Kinh Di Đà',
        'is_active' => true,
        'display_order' => 4,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.temple-scripture-category.detail', $category->id));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture-category/show')
            ->where('item.id', $category->id)
            ->where('item.scripture_category_name', 'Kinh Di Đà')
            ->where('item.creator_name', $this->user->username)
            ->has('parentCategories')
            ->has('urls.index')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );
});

test('update action detects unchanged data and returns info message', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'kinh-duoc-su',
        'scripture_category_name' => 'Kinh Dược Sư',
        'is_active' => true,
        'display_order' => 5,
        'version' => 1,
    ]);

    $response = $this->put(route('admin.temple-scripture-category.update', $category->id), [
        'scripture_category_name' => 'Kinh Dược Sư',
        'display_order' => 5,
        'is_active' => true,
        'version' => 1,
    ]);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action modifies scripture category and increments version', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'kinh-pho-mon',
        'scripture_category_name' => 'Kinh Phổ Môn',
        'is_active' => true,
        'display_order' => 6,
        'version' => 1,
    ]);

    $response = $this->put(route('admin.temple-scripture-category.update', $category->id), [
        'scripture_category_name' => 'Kinh Phổ Môn Giảng Giải',
        'display_order' => 6,
        'is_active' => true,
        'version' => 1,
    ]);

    $category->refresh();

    expect($category->scripture_category_name)->toBe('Kinh Phổ Môn Giảng Giải');
    expect($category->version)->toBe(2);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));

    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'concurrency-scripture',
        'scripture_category_name' => 'Concurrency Scripture',
        'is_active' => true,
        'display_order' => 7,
        'version' => 2,
    ]);

    $response = $this->put(route('admin.temple-scripture-category.update', $category->id), [
        'scripture_category_name' => 'Updated Stale',
        'display_order' => 7,
        'is_active' => true,
        'version' => 1,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));
});

test('confirm delete and destroy detach child categories and cascade soft delete scriptures', function () {
    $category = TempleScriptureCategory::create([
        'slug' => 'category-to-delete',
        'scripture_category_name' => 'Danh Mục Cần Xóa',
        'is_active' => true,
        'display_order' => 8,
        'version' => 1,
    ]);

    $childCategory = TempleScriptureCategory::create([
        'parent_id' => $category->id,
        'slug' => 'child-category',
        'scripture_category_name' => 'Danh Mục Con',
        'is_active' => true,
        'display_order' => 9,
        'version' => 1,
    ]);

    $scripture = TempleScripture::create([
        'category_id' => $category->id,
        'title' => 'Kinh Thuộc Danh Mục Cần Xóa',
        'slug' => 'kinh-thuoc-danh-muc-can-xoa',
        'summary' => 'Tóm tắt kinh sách',
        'status' => 'published',
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture-category.confirmDelete', $category->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture-category/delete')
            ->where('item.id', $category->id)
            ->where('childCategories.0.title', 'Danh Mục Con')
            ->where('scriptures.0.title', 'Kinh Thuộc Danh Mục Cần Xóa')
            ->has('urls.index')
            ->has('urls.delete')
        );

    $response = $this->delete(route('admin.temple-scripture-category.delete', $category->id));

    $category->refresh();
    $childCategory->refresh();
    $scripture->refresh();

    expect($category->deleted_at)->not->toBeNull();
    expect($childCategory->parent_id)->toBeNull();
    expect($scripture->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.temple-scripture-category.index'));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.deleted'));

    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('create page exposes hierarchical parent categories with level and eligibility flags', function () {
    $level1 = TempleScriptureCategory::create([
        'scripture_category_name' => 'Cấp 1',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $level2 = TempleScriptureCategory::create([
        'parent_id' => $level1->id,
        'scripture_category_name' => 'Cấp 2',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $level3 = TempleScriptureCategory::create([
        'parent_id' => $level2->id,
        'scripture_category_name' => 'Cấp 3',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture-category.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture-category/create')
            ->has('parentCategories', 3)
            ->where('parentCategories.0.id', $level1->id)
            ->where('parentCategories.0.level', 1)
            ->where('parentCategories.0.can_be_parent', true)
            ->where('parentCategories.1.id', $level2->id)
            ->where('parentCategories.1.level', 2)
            ->where('parentCategories.1.can_be_parent', true)
            ->where('parentCategories.2.id', $level3->id)
            ->where('parentCategories.2.level', 3)
            ->where('parentCategories.2.can_be_parent', false)
        );
});

test('store rejects parent category at level 3 to enforce max 3 levels', function () {
    $level1 = TempleScriptureCategory::create([
        'scripture_category_name' => 'Cấp 1',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $level2 = TempleScriptureCategory::create([
        'parent_id' => $level1->id,
        'scripture_category_name' => 'Cấp 2',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $level3 = TempleScriptureCategory::create([
        'parent_id' => $level2->id,
        'scripture_category_name' => 'Cấp 3',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    $response = $this->post(route('admin.temple-scripture-category.store'), [
        'parent_id' => $level3->id,
        'scripture_category_name' => 'Cấp 4 Không Hợp Lệ',
        'is_active' => true,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    expect(TempleScriptureCategory::where('scripture_category_name', 'Cấp 4 Không Hợp Lệ')->exists())->toBeFalse();
});

test('update rejects moving category with children under level 2 parent', function () {
    $rootA = TempleScriptureCategory::create([
        'scripture_category_name' => 'Root A',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $level2A = TempleScriptureCategory::create([
        'parent_id' => $rootA->id,
        'scripture_category_name' => 'Level 2 A',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $rootB = TempleScriptureCategory::create([
        'scripture_category_name' => 'Root B',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    TempleScriptureCategory::create([
        'parent_id' => $rootB->id,
        'scripture_category_name' => 'Child B',
        'display_order' => 4,
        'is_active' => true,
        'version' => 1,
    ]);

    $response = $this->put(route('admin.temple-scripture-category.update', $rootB->id), [
        'parent_id' => $level2A->id,
        'scripture_category_name' => 'Root B',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    expect($rootB->fresh()->parent_id)->toBeNull();
});
