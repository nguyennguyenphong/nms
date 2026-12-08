<?php

use App\Models\ActivityLog;
use App\Models\TempleNews;
use App\Models\TempleNewsCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists news categories successfully', function () {
    TempleNewsCategory::create([
        'slug' => 'tin-phat-su',
        'news_category_name' => 'Tin Phật Sự',
        'description' => 'Mô tả các tin tức Phật sự tại chùa',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Tin Phật Sự');
    $response->assertSee('TNC-TEST-001');
})->group('legacy-blade');

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-news-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo danh mục tin tức');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
})->group('legacy-blade');

test('store action creates a new news category and records audit observer', function () {
    $payload = [
        'news_category_name' => 'Thông Bạch Phật Sự',
        'description' => 'Các thông bạch chính thức từ ban trị sự',
        'is_active' => true,
        'display_order' => 5,
    ];

    $response = $this->post(route('admin.temple-news-category.store'), $payload);

    $category = TempleNewsCategory::where('news_category_name', 'Thông Bạch Phật Sự')->first();

    expect($category)->not->toBeNull();
    expect($category->id)->not->toBeNull();
    expect(Str::isUuid($category->id))->toBeFalse();
    expect($category->slug)->toBe('thong-bach-phat-su');
    expect($category->display_order)->toBe(5);
    expect($category->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-news-category.detail', $category->id));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleNewsCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-news-category.store'), [
        'news_category_name' => '',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['news_category_name']);
});

test('store action auto increments display_order when left empty', function () {
    TempleNewsCategory::create([
        'slug' => 'danh-muc-co-san',
        'news_category_name' => 'Danh Mục Có Sẵn',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'news_category_name' => 'Danh Mục Tự Tăng Thứ Tự',
        'is_active' => true,
        'display_order' => null,
    ];

    $response = $this->post(route('admin.temple-news-category.store'), $payload);

    $category = TempleNewsCategory::where('news_category_name', 'Danh Mục Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
    $response->assertRedirect(route('admin.temple-news-category.detail', $category->id));
});

test('store and update action allow duplicate display_order without error', function () {
    TempleNewsCategory::create([
        'slug' => 'danh-muc-trung-thu-tu',
        'news_category_name' => 'Danh Mục Trùng Thứ Tự',
        'display_order' => 8,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'news_category_name' => 'Danh Mục Cùng Thứ Tự 8',
        'is_active' => true,
        'display_order' => 8,
    ];

    $response = $this->post(route('admin.temple-news-category.store'), $payload);

    $newCategory = TempleNewsCategory::where('news_category_name', 'Danh Mục Cùng Thứ Tự 8')->first();

    expect($newCategory)->not->toBeNull();
    expect($newCategory->display_order)->toBe(8);
    $response->assertRedirect(route('admin.temple-news-category.detail', $newCategory->id));
});

test('detail page renders successfully via get request', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'tin-tu-thien',
        'news_category_name' => 'Tin Từ Thiện',
        'description' => 'Mô tả tin từ thiện',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news-category.detail', $category->id));
    $response->assertStatus(200);
    $response->assertSee('Tin Từ Thiện');
    $response->assertSee('TNC-TEST-002');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee('Xóa');
    $response->assertSee(route('admin.temple-news-category.confirmDelete', $category->id));
})->group('legacy-blade');

test('update action modifies category and increments optimistic locking version', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'tin-tuc-noi-bat',
        'news_category_name' => 'Tin Tức Nổi Bật',
        'description' => 'Mô tả tin tức nổi bật',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ]);

    $payload = [
        'news_category_name' => 'Tin Tức Nổi Bật 2026',
        'description' => 'Mô tả chi tiết đã cập nhật',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news-category.update', $category->id), $payload);

    $response->assertRedirect(route('admin.temple-news-category.detail', $category->id));

    $category->refresh();
    expect($category->news_category_name)->toBe('Tin Tức Nổi Bật 2026');
    expect($category->version)->toBe(2);
});

test('update action returns info toast when no fields are modified', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'tin-tuc-khong-doi',
        'news_category_name' => 'Tin Tức Không Đổi',
        'description' => 'Mô tả giữ nguyên',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ]);

    $payload = [
        'news_category_name' => 'Tin Tức Không Đổi',
        'slug' => 'tin-tuc-khong-doi',
        'description' => 'Mô tả giữ nguyên',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news-category.update', $category->id), $payload);

    $response->assertRedirect(route('admin.temple-news-category.detail', $category->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));

    $category->refresh();
    expect($category->version)->toBe(1);
});

test('update action fails with optimistic lock conflict when version is stale', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'phong-su-anh',
        'news_category_name' => 'Phóng Sự Ảnh',
        'description' => 'Mô tả phóng sự ảnh',
        'is_active' => true,
        'display_order' => 4,
        'version' => 2,
    ]);

    $payload = [
        'news_category_name' => 'Phóng Sự Ảnh Mới',
        'description' => 'Thử cập nhật với version cũ',
        'is_active' => true,
        'display_order' => 4,
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.temple-news-category.update', $category->id), $payload);

    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));

    $category->refresh();
    expect($category->news_category_name)->toBe('Phóng Sự Ảnh');
    expect($category->version)->toBe(2);
});

test('confirm delete page displays associated news before deletion', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'tin-dac-biet',
        'news_category_name' => 'Tin Đặc Biệt',
        'description' => 'Danh mục tin đặc biệt',
        'is_active' => true,
        'display_order' => 10,
        'version' => 1,
    ]);

    $news = TempleNews::create([
        'category_id' => $category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài viết tin tức phật sự đầu xuân',
        'slug' => 'bai-viet-tin-tuc-phat-su-dau-xuan',
        'summary' => 'Tóm tắt bài viết đầu xuân...',
        'content' => 'Nội dung chi tiết bài viết...',
        'status' => 'published',
    ]);

    $response = $this->get(route('admin.temple-news-category.confirmDelete', $category->id));

    $response->assertStatus(200);
    $response->assertSee('Bài viết tin tức phật sự đầu xuân');
    $response->assertSee('NEWS-TEST-001');
    $response->assertSee('Danh mục này đang chứa');
})->group('legacy-blade');

test('delete action soft deletes category and cascades to associated news', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'danh-muc-sap-xoa',
        'news_category_name' => 'Danh Mục Sắp Xóa',
        'description' => 'Mô tả danh mục sắp xóa',
        'is_active' => true,
        'display_order' => 20,
        'version' => 1,
    ]);

    $news = TempleNews::create([
        'category_id' => $category->id,
        'author_id' => $this->user->id,
        'title' => 'Tin Bài Đi Kèm Sắp Xóa',
        'slug' => 'tin-bai-di-kem-sap-xoa',
        'summary' => 'Tóm tắt tin bài...',
        'content' => 'Nội dung tin bài...',
        'status' => 'draft',
    ]);

    $response = $this->delete(route('admin.temple-news-category.delete', $category->id));

    $response->assertRedirect(route('admin.temple-news-category.index'));

    expect(TempleNewsCategory::where('id', $category->id)->exists())->toBeFalse();
    expect(TempleNewsCategory::withTrashed()->where('id', $category->id)->first()->deleted_at)->not->toBeNull();

    expect(TempleNews::where('id', $news->id)->exists())->toBeFalse();
    expect(TempleNews::withTrashed()->where('id', $news->id)->first()->deleted_at)->not->toBeNull();

    // Verify activity log recorded soft delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleNewsCategory::class)
        ->where('record_id', $category->id)
        ->exists();
    expect($logExists)->toBeTrue();
});

test('index datatable search filters across all table columns', function () {
    $creator = User::factory()->create([
        'username' => 'newscreator',
        'email' => 'newscreator@example.com',
    ]);

    $updater = User::factory()->create([
        'username' => 'newsupdater',
        'email' => 'newsupdater@example.com',
    ]);

    $cat1 = TempleNewsCategory::create([
        'slug' => 'phat-su-mua-xuan',
        'news_category_name' => 'Phật Sự Mùa Xuân',
        'description' => 'Chương trình tu học xuân đặc biệt',
        'is_active' => true,
        'display_order' => 15,
        'version' => 1,
        'created_by' => $creator->id,
        'updated_by' => $updater->id,
        'created_at' => Carbon::parse('2026-05-20 08:30:00'),
        'updated_at' => Carbon::parse('2026-06-15 14:45:00'),
    ]);

    $cat1->created_at = Carbon::parse('2026-05-20 08:30:00');
    $cat1->saveQuietly();

    $cat2 = TempleNewsCategory::create([
        'slug' => 'thong-bao-khan-cap',
        'news_category_name' => 'Thông Báo Khẩn Cấp',
        'description' => 'Nội dung thông báo khẩn',
        'is_active' => false,
        'display_order' => 88,
        'version' => 1,
    ]);
    $cat2->created_at = Carbon::parse('2026-01-10 09:00:00');
    $cat2->saveQuietly();

    $this->get(route('admin.temple-news-category.index', ['search' => 'TNC-FIND-AAA']))
        ->assertOk()
        ->assertSee('Phật Sự Mùa Xuân')
        ->assertDontSee('Thông Báo Khẩn Cấp');

    $this->get(route('admin.temple-news-category.index', ['search' => 'tu học xuân']))
        ->assertOk()
        ->assertSee('TNC-FIND-AAA')
        ->assertDontSee('TNC-FIND-BBB');

    $this->get(route('admin.temple-news-category.index', ['search' => '15']))
        ->assertOk()
        ->assertSee('TNC-FIND-AAA');

    $this->get(route('admin.temple-news-category.index', ['search' => 'newscreator']))
        ->assertOk()
        ->assertSee('Phật Sự Mùa Xuân')
        ->assertDontSee('Thông Báo Khẩn Cấp');

    $this->get(route('admin.temple-news-category.index', ['search' => 'newsupdater']))
        ->assertOk()
        ->assertSee('Phật Sự Mùa Xuân')
        ->assertDontSee('Thông Báo Khẩn Cấp');

    $this->get(route('admin.temple-news-category.index', ['search' => 'Hiển thị']))
        ->assertOk()
        ->assertSee('Phật Sự Mùa Xuân')
        ->assertDontSee('Thông Báo Khẩn Cấp');

    $this->get(route('admin.temple-news-category.index', ['search' => 'Ẩn']))
        ->assertOk()
        ->assertSee('Thông Báo Khẩn Cấp')
        ->assertDontSee('Phật Sự Mùa Xuân');

    $this->get(route('admin.temple-news-category.index', ['search' => '20/05/2026']))
        ->assertOk()
        ->assertSee('Phật Sự Mùa Xuân')
        ->assertDontSee('Thông Báo Khẩn Cấp');

    $this->get(route('admin.temple-news-category.index', ['search' => '%&*0']))
        ->assertOk()
        ->assertSee('Không tìm thấy dữ liệu phù hợp');
})->group('legacy-blade');

test('index datatable returns structured json response when requested via ajax', function () {
    TempleNewsCategory::create([
        'slug' => 'danh-muc-tin-json',
        'news_category_name' => 'Danh Mục Tin JSON',
        'description' => 'Mô tả danh mục JSON',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-news-category.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'slug',
                    'news_category_name',
                    'description',
                    'is_active',
                    'display_order',
                    'version',
                    'creator_name',
                    'updater_name',
                    'created_at',
                    'updated_at',
                ],
            ],
            'meta' => [
                'current_page',
                'per_page',
                'total',
                'last_page',
                'from',
                'to',
            ],
            'recordsTotal',
            'recordsFiltered',
        ]);

    expect($response->json('success'))->toBeTrue();
    expect($response->json('recordsTotal'))->toBeGreaterThanOrEqual(1);
});

test('inertia pages render expected components and props for temple news category', function () {
    $category = TempleNewsCategory::create([
        'slug' => 'tin-inertia',
        'news_category_name' => 'Tin Tức Inertia',
        'description' => 'Mô tả danh mục Inertia',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-news-category.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news-category/index')
            ->has('categories.data')
            ->has('totalCategories')
            ->has('totalActive')
            ->has('totalHidden')
            ->has('totalDeletedData')
            ->has('filters')
            ->has('urls.index')
            ->has('urls.create')
        );

    $this->get(route('admin.temple-news-category.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news-category/create')
            ->has('urls.index')
            ->has('urls.store')
        );

    $this->get(route('admin.temple-news-category.detail', $category->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news-category/show')
            ->where('item.id', $category->id)
            ->where('item.news_category_name', 'Tin Tức Inertia')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );

    $this->get(route('admin.temple-news-category.confirmDelete', $category->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news-category/delete')
            ->where('item.id', $category->id)
            ->has('newsItems')
            ->has('urls.delete')
        );
});
