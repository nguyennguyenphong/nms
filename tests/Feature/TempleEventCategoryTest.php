<?php

use App\Models\ActivityLog;
use App\Models\TempleEvent;
use App\Models\TempleEventCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists event categories successfully', function () {
    $category = TempleEventCategory::create([
        'slug' => 'le-hoi-phat-giao',
        'event_category_name' => 'Lễ Hội Phật Giáo',
        'description' => 'Mô tả các lễ hội Phật giáo tại chùa',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event-category.index'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/index')
            ->where('categories.data.0.event_category_name', 'Lễ Hội Phật Giáo')
            ->where('categories.data.0.id', $category->id)
            ->where('categories.data.0.delete_confirmation_url', route('admin.temple-event-category.confirmDelete', $category->id))
        );
});

test('index returns an Inertia response for XMLHttpRequest visits', function () {
    $category = TempleEventCategory::create([
        'slug' => 'ajax-inertia-category',
        'event_category_name' => 'AJAX Inertia Category',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html, application/xhtml+xml',
    ])->get(route('admin.temple-event-category.index'));

    $response->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/index')
            ->where('categories.data.0.id', $category->id)
        );
});

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-event-category.create'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/create')
            ->where('labels.create_title', 'Tạo danh mục sự kiện')
            ->has('urls.store')
        );
});

test('store action creates a new event category and records audit observer', function () {
    $payload = [
        'event_category_name' => 'Đại Lễ Phật Đản',
        'description' => 'Tổ chức các sự kiện mừng đại lễ Phật đản',
        'is_active' => true,
        'display_order' => 5,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $category = TempleEventCategory::where('event_category_name', 'Đại Lễ Phật Đản')->first();

    expect($category)->not->toBeNull();
    expect($category->id)->not->toBeNull();
    expect(Str::isUuid($category->id))->toBeFalse();
    expect($category->slug)->toBe('dai-le-phat-dan');
    expect($category->display_order)->toBe(5);
    expect($category->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-event-category.detail', $category->id));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleEventCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-event-category.store'), [
        'event_category_name' => '',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['event_category_name']);
});

test('store action auto increments display_order when left empty', function () {
    TempleEventCategory::create([
        'slug' => 'danh-muc-co-san',
        'event_category_name' => 'Danh Mục Có Sẵn',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'event_category_name' => 'Danh Mục Tự Tăng Thứ Tự',
        'is_active' => true,
        'display_order' => null,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $category = TempleEventCategory::where('event_category_name', 'Danh Mục Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
    $response->assertRedirect(route('admin.temple-event-category.detail', $category->id));
});

test('store and update action allow duplicate display_order without error', function () {
    TempleEventCategory::create([
        'slug' => 'danh-muc-trung-thu-tu',
        'event_category_name' => 'Danh Mục Trùng Thứ Tự',
        'display_order' => 8,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'event_category_name' => 'Danh Mục Cùng Thứ Tự 8',
        'is_active' => true,
        'display_order' => 8,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $newCategory = TempleEventCategory::where('event_category_name', 'Danh Mục Cùng Thứ Tự 8')->first();

    expect($newCategory)->not->toBeNull();
    expect($newCategory->display_order)->toBe(8);
    $response->assertRedirect(route('admin.temple-event-category.detail', $newCategory->id));
});

test('detail page renders successfully via get request', function () {
    $category = TempleEventCategory::create([
        'slug' => 'khoa-tu-mua-he',
        'event_category_name' => 'Khóa Tu Mùa Hè',
        'description' => 'Mô tả khóa tu mùa hè',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event-category.detail', $category->id));
    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/show')
            ->where('item.event_category_name', 'Khóa Tu Mùa Hè')
            ->where('item.slug', 'khoa-tu-mua-he')
            ->where('urls.deleteConfirmation', route('admin.temple-event-category.confirmDelete', $category->id))
        );
});

test('update action modifies category and increments optimistic locking version', function () {
    $category = TempleEventCategory::create([
        'slug' => 'le-vu-lan',
        'event_category_name' => 'Đại Lễ Vu Lan Báo Hiếu',
        'description' => 'Mô tả đại lễ Vu Lan',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ]);

    $payload = [
        'event_category_name' => 'Đại Lễ Vu Lan Báo Hiếu 2026',
        'description' => 'Mô tả chi tiết đã cập nhật',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event-category.update', $category->id), $payload);

    $response->assertRedirect(route('admin.temple-event-category.detail', $category->id));

    $category->refresh();
    expect($category->event_category_name)->toBe('Đại Lễ Vu Lan Báo Hiếu 2026');
    expect($category->version)->toBe(2);
});

test('update action fails with optimistic lock conflict when version is stale', function () {
    $category = TempleEventCategory::create([
        'slug' => 'le-cau-an',
        'event_category_name' => 'Lễ Cầu An Đầu Năm',
        'description' => 'Mô tả lễ cầu an',
        'is_active' => true,
        'display_order' => 4,
        'version' => 2,
    ]);

    $payload = [
        'event_category_name' => 'Lễ Cầu An Đầu Năm Mới',
        'description' => 'Thử cập nhật với version cũ',
        'is_active' => true,
        'display_order' => 4,
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.temple-event-category.update', $category->id), $payload);

    $response->assertSessionHas('toast');
    $toast = session('toast');
    expect($toast['type'])->toBe('danger');

    $category->refresh();
    expect($category->event_category_name)->toBe('Lễ Cầu An Đầu Năm');
    expect($category->version)->toBe(2);
});

test('confirm delete page displays associated events before deletion', function () {
    $category = TempleEventCategory::create([
        'slug' => 'su-kien-dac-biet',
        'event_category_name' => 'Sự Kiện Đặc Biệt',
        'description' => 'Danh mục sự kiện đặc biệt',
        'is_active' => true,
        'display_order' => 10,
        'version' => 1,
    ]);

    $event = TempleEvent::create([
        'event_category_id' => $category->id,
        'title' => 'Lễ Đặt Đá Xây Dựng Bảo Tháp',
        'slug' => 'le-dat-da-xay-dung-bao-thap',
        'description' => 'Mô tả lễ đặt đá',
        'content' => 'Nội dung chi tiết lễ đặt đá',
        'location' => 'Khuôn viên Chùa Long Khánh',
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
        'status' => 'published',
    ]);

    $response = $this->get(route('admin.temple-event-category.confirmDelete', $category->id));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/delete')
            ->where('item.event_category_name', 'Sự Kiện Đặc Biệt')
            ->where('events.0.title', 'Lễ Đặt Đá Xây Dựng Bảo Tháp')
            ->where('urls.delete', route('admin.temple-event-category.delete', $category->id))
        );
});

test('delete action soft deletes category and cascades to associated events', function () {
    $category = TempleEventCategory::create([
        'slug' => 'danh-muc-sap-xoa',
        'event_category_name' => 'Danh Mục Sắp Xóa',
        'description' => 'Mô tả danh mục sắp xóa',
        'is_active' => true,
        'display_order' => 20,
        'version' => 1,
    ]);

    $event = TempleEvent::create([
        'event_category_id' => $category->id,
        'title' => 'Sự Kiện Kèm Theo',
        'slug' => 'su-kien-kem-theo',
        'description' => 'Mô tả sự kiện kèm theo',
        'content' => 'Nội dung sự kiện kèm theo',
        'location' => 'Giảng đường',
        'start_date' => now()->addDays(10),
        'end_date' => now()->addDays(11),
        'status' => 'draft',
    ]);

    $response = $this->delete(route('admin.temple-event-category.delete', $category->id));

    $response->assertRedirect(route('admin.temple-event-category.index'));

    expect(TempleEventCategory::where('id', $category->id)->exists())->toBeFalse();
    expect(TempleEventCategory::withTrashed()->where('id', $category->id)->first()->deleted_at)->not->toBeNull();

    expect(TempleEvent::where('id', $event->id)->exists())->toBeFalse();
    expect(TempleEvent::withTrashed()->where('id', $event->id)->first()->deleted_at)->not->toBeNull();

    // Verify activity log recorded soft delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleEventCategory::class)
        ->where('record_id', $category->id)
        ->exists();
    expect($logExists)->toBeTrue();
});

test('index search filters categories by their supported fields', function () {
    $creator = User::factory()->create([
        'username' => 'creatoruser',
        'email' => 'creator@example.com',
    ]);

    $updater = User::factory()->create([
        'username' => 'updateruser',
        'email' => 'updater@example.com',
    ]);

    $cat1 = TempleEventCategory::create([
        'slug' => 'khoa-tu-mua-he',
        'event_category_name' => 'Khóa Tu Mùa Hè',
        'description' => 'Chương trình tu học hè đặc biệt',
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

    $cat2 = TempleEventCategory::create([
        'slug' => 'le-cau-an-dau-nam',
        'event_category_name' => 'Lễ Cầu An Đầu Năm',
        'description' => 'Nghi lễ tâm linh đầu năm mới',
        'is_active' => false,
        'display_order' => 88,
        'version' => 1,
    ]);
    $cat2->created_at = Carbon::parse('2026-01-10 09:00:00');
    $cat2->saveQuietly();

    foreach ([
        'TEC-FIND-AAA',
        'tu học hè',
        '15',
        'creatoruser',
        'updateruser',
        'Hiển thị',
        '20/05/2026',
    ] as $query) {
        $this->get(route('admin.temple-event-category.index', ['search' => $query]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/temple-event-category/index')
                ->where('categories.data.0.event_category_name', 'Khóa Tu Mùa Hè')
            );
    }

    $this->get(route('admin.temple-event-category.index', ['search' => 'Ẩn']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('categories.data.0.event_category_name', 'Lễ Cầu An Đầu Năm')
        );

    $this->get(route('admin.temple-event-category.index', ['search' => '%&*0']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('categories.data', [])
        );
});

test('index sorts categories by selected column and paginates results', function () {
    foreach (range(0, 10) as $index) {
        TempleEventCategory::create([
            'slug' => sprintf('category-%02d', $index),
            'event_category_name' => sprintf('Category %02d', $index),
            'is_active' => true,
            'display_order' => $index + 1,
            'version' => 1,
        ]);
    }

    $response = $this->get(route('admin.temple-event-category.index', [
        'sort_by' => 'slug',
        'sort_dir' => 'desc',
        'per_page' => 10,
        'page' => 2,
    ]));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-event-category/index')
            ->where('filters.sort_by', 'slug')
            ->where('filters.sort_dir', 'desc')
            ->where('categories.current_page', 2)
            ->where('categories.per_page', 10)
            ->where('categories.total', 11)
            ->where('categories.data.0.slug', 'category-00')
            ->has('categories.data', 1)
        );
});

test('index normalizes unsupported table query parameters', function () {
    $response = $this->get(route('admin.temple-event-category.index', [
        'sort_by' => ['unsupported'],
        'sort_dir' => 'sideways',
        'per_page' => 500,
        'page' => 0,
    ]));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.sort_by', 'display_order')
            ->where('filters.sort_dir', 'asc')
            ->where('categories.per_page', 10)
            ->where('categories.current_page', 1)
        );
});

test('index datatable returns structured json response when requested via ajax', function () {
    TempleEventCategory::create([
        'slug' => 'danh-muc-json',
        'event_category_name' => 'Danh Mục JSON',
        'description' => 'Mô tả danh mục JSON',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-event-category.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'id',
                    'slug',
                    'event_category_name',
                    'description',
                    'is_active',
                    'is_active_label',
                    'is_active_badge',
                    'display_order',
                    'version',
                    'created_name',
                    'updated_name',
                    'created_at',
                    'updated_at',
                    'created_at_formatted',
                    'updated_at_formatted',
                    'detail_url',
                    'delete_url',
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
    expect($response->json('data.0.detail_url'))->toBe(route('admin.temple-event-category.detail', $response->json('data.0.id')));
});

test('index returns json for ajax requests without the Inertia protocol header', function () {
    $response = $this->withHeaders([
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html',
    ])->get(route('admin.temple-event-category.index'));

    $response->assertOk()
        ->assertJsonStructure(['success', 'data', 'meta']);
});
