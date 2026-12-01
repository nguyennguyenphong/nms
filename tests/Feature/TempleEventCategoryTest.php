<?php

use App\Models\ActivityLog;
use App\Models\TempleEvent;
use App\Models\TempleEventCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists event categories successfully', function () {
    TempleEventCategory::create([
        'code' => 'TEC-TEST-001',
        'slug' => 'le-hoi-phat-giao',
        'event_category_name' => 'Lễ Hội Phật Giáo',
        'description' => 'Mô tả các lễ hội Phật giáo tại chùa',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Lễ Hội Phật Giáo');
    $response->assertSee('TEC-TEST-001');
});

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-event-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo danh mục sự kiện');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
});

test('store action creates a new event category and records audit observer', function () {
    $payload = [
        'event_category_name' => 'Đại Lễ Phật Đản',
        'description' => 'Tổ chức các sự kiện mừng đại lễ Phật đản',
        'is_active' => 1,
        'display_order' => 5,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $category = TempleEventCategory::where('event_category_name', 'Đại Lễ Phật Đản')->first();

    expect($category)->not->toBeNull();
    expect($category->code)->not->toBeNull();
    expect(Str::isUuid($category->code))->toBeFalse();
    expect($category->slug)->toBe('dai-le-phat-dan');
    expect($category->display_order)->toBe(5);
    expect($category->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-event-category.detail', $category->code));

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
        'is_active' => 1,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['event_category_name']);
});

test('store action auto increments display_order when left empty', function () {
    TempleEventCategory::create([
        'code' => 'TEC-EXIST-001',
        'slug' => 'danh-muc-co-san',
        'event_category_name' => 'Danh Mục Có Sẵn',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'event_category_name' => 'Danh Mục Tự Tăng Thứ Tự',
        'is_active' => 1,
        'display_order' => null,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $category = TempleEventCategory::where('event_category_name', 'Danh Mục Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
    $response->assertRedirect(route('admin.temple-event-category.detail', $category->code));
});

test('store and update action allow duplicate display_order without error', function () {
    TempleEventCategory::create([
        'code' => 'TEC-EXIST-002',
        'slug' => 'danh-muc-trung-thu-tu',
        'event_category_name' => 'Danh Mục Trùng Thứ Tự',
        'display_order' => 8,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'event_category_name' => 'Danh Mục Cùng Thứ Tự 8',
        'is_active' => 1,
        'display_order' => 8,
    ];

    $response = $this->post(route('admin.temple-event-category.store'), $payload);

    $newCategory = TempleEventCategory::where('event_category_name', 'Danh Mục Cùng Thứ Tự 8')->first();

    expect($newCategory)->not->toBeNull();
    expect($newCategory->display_order)->toBe(8);
    $response->assertRedirect(route('admin.temple-event-category.detail', $newCategory->code));
});

test('detail page renders successfully via get request', function () {
    $category = TempleEventCategory::create([
        'code' => 'TEC-TEST-002',
        'slug' => 'khoa-tu-mua-he',
        'event_category_name' => 'Khóa Tu Mùa Hè',
        'description' => 'Mô tả khóa tu mùa hè',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    // Test GET detail route
    $response = $this->get(route('admin.temple-event-category.detail', $category->code));
    $response->assertStatus(200);
    $response->assertSee('Khóa Tu Mùa Hè');
    $response->assertSee('TEC-TEST-002');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee('Xóa');
    $response->assertSee(route('admin.temple-event-category.confirmDelete', $category->code));
});

test('update action modifies category and increments optimistic locking version', function () {
    $category = TempleEventCategory::create([
        'code' => 'TEC-TEST-003',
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
        'is_active' => 1,
        'display_order' => 3,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event-category.update', $category->code), $payload);

    $response->assertRedirect(route('admin.temple-event-category.detail', $category->code));

    $category->refresh();
    expect($category->event_category_name)->toBe('Đại Lễ Vu Lan Báo Hiếu 2026');
    expect($category->version)->toBe(2);
});

test('update action fails with optimistic lock conflict when version is stale', function () {
    $category = TempleEventCategory::create([
        'code' => 'TEC-TEST-004',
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
        'is_active' => 1,
        'display_order' => 4,
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.temple-event-category.update', $category->code), $payload);

    $response->assertSessionHas('toast');
    $toast = session('toast');
    expect($toast['type'])->toBe('danger');

    $category->refresh();
    expect($category->event_category_name)->toBe('Lễ Cầu An Đầu Năm');
    expect($category->version)->toBe(2);
});

test('confirm delete page displays associated events before deletion', function () {
    $category = TempleEventCategory::create([
        'code' => 'TEC-TEST-005',
        'slug' => 'su-kien-dac-biet',
        'event_category_name' => 'Sự Kiện Đặc Biệt',
        'description' => 'Danh mục sự kiện đặc biệt',
        'is_active' => true,
        'display_order' => 10,
        'version' => 1,
    ]);

    $event = TempleEvent::create([
        'code' => 'EVT-TEST-001',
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

    $response = $this->get(route('admin.temple-event-category.confirmDelete', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Lễ Đặt Đá Xây Dựng Bảo Tháp');
    $response->assertSee('EVT-TEST-001');
    $response->assertSee('Danh mục này đang chứa');
});

test('delete action soft deletes category and cascades to associated events', function () {
    $category = TempleEventCategory::create([
        'code' => 'TEC-TEST-006',
        'slug' => 'danh-muc-sap-xoa',
        'event_category_name' => 'Danh Mục Sắp Xóa',
        'description' => 'Mô tả danh mục sắp xóa',
        'is_active' => true,
        'display_order' => 20,
        'version' => 1,
    ]);

    $event = TempleEvent::create([
        'code' => 'EVT-TEST-002',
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

    $response = $this->delete(route('admin.temple-event-category.delete', $category->code));

    $response->assertRedirect(route('admin.temple-event-category.index'));

    expect(TempleEventCategory::where('code', $category->code)->exists())->toBeFalse();
    expect(TempleEventCategory::withTrashed()->where('code', $category->code)->first()->deleted_at)->not->toBeNull();

    expect(TempleEvent::where('code', $event->code)->exists())->toBeFalse();
    expect(TempleEvent::withTrashed()->where('code', $event->code)->first()->deleted_at)->not->toBeNull();

    // Verify activity log recorded soft delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleEventCategory::class)
        ->where('record_id', $category->id)
        ->exists();
    expect($logExists)->toBeTrue();
});

test('index datatable search filters across all table columns', function () {
    $creator = User::factory()->create([
        'code' => 'USR-CREATOR-01',
        'username' => 'creatoruser',
        'email' => 'creator@example.com',
    ]);

    $updater = User::factory()->create([
        'code' => 'USR-UPDATER-01',
        'username' => 'updateruser',
        'email' => 'updater@example.com',
    ]);

    $cat1 = TempleEventCategory::create([
        'code' => 'TEC-FIND-AAA',
        'slug' => 'khoa-tu-mua-he',
        'event_category_name' => 'Khóa Tu Mùa Hè',
        'description' => 'Chương trình tu học hè đặc biệt',
        'is_active' => true,
        'display_order' => 15,
        'version' => 1,
        'created_by' => $creator->id,
        'updated_by' => $updater->id,
        'created_at' => \Carbon\Carbon::parse('2026-05-20 08:30:00'),
        'updated_at' => \Carbon\Carbon::parse('2026-06-15 14:45:00'),
    ]);

    $cat1->created_at = \Carbon\Carbon::parse('2026-05-20 08:30:00');
    $cat1->saveQuietly();

    $cat2 = TempleEventCategory::create([
        'code' => 'TEC-FIND-BBB',
        'slug' => 'le-cau-an-dau-nam',
        'event_category_name' => 'Lễ Cầu An Đầu Năm',
        'description' => 'Nghi lễ tâm linh đầu năm mới',
        'is_active' => false,
        'display_order' => 88,
        'version' => 1,
    ]);
    $cat2->created_at = \Carbon\Carbon::parse('2026-01-10 09:00:00');
    $cat2->saveQuietly();

    $this->get(route('admin.temple-event-category.index', ['search' => 'TEC-FIND-AAA']))
        ->assertOk()
        ->assertSee('Khóa Tu Mùa Hè')
        ->assertDontSee('Lễ Cầu An Đầu Năm');

    $this->get(route('admin.temple-event-category.index', ['search' => 'tu học hè']))
        ->assertOk()
        ->assertSee('TEC-FIND-AAA')
        ->assertDontSee('TEC-FIND-BBB');

    $this->get(route('admin.temple-event-category.index', ['search' => '15']))
        ->assertOk()
        ->assertSee('TEC-FIND-AAA');

    $this->get(route('admin.temple-event-category.index', ['search' => 'creatoruser']))
        ->assertOk()
        ->assertSee('Khóa Tu Mùa Hè')
        ->assertDontSee('Lễ Cầu An Đầu Năm');

    $this->get(route('admin.temple-event-category.index', ['search' => 'updateruser']))
        ->assertOk()
        ->assertSee('Khóa Tu Mùa Hè')
        ->assertDontSee('Lễ Cầu An Đầu Năm');

    $this->get(route('admin.temple-event-category.index', ['search' => 'Hiển thị']))
        ->assertOk()
        ->assertSee('Khóa Tu Mùa Hè')
        ->assertDontSee('Lễ Cầu An Đầu Năm');

    $this->get(route('admin.temple-event-category.index', ['search' => 'Ẩn']))
        ->assertOk()
        ->assertSee('Lễ Cầu An Đầu Năm')
        ->assertDontSee('Khóa Tu Mùa Hè');

    $this->get(route('admin.temple-event-category.index', ['search' => '20/05/2026']))
        ->assertOk()
        ->assertSee('Khóa Tu Mùa Hè')
        ->assertDontSee('Lễ Cầu An Đầu Năm');

    $this->get(route('admin.temple-event-category.index', ['search' => '%&*0']))
        ->assertOk()
        ->assertSee('Không tìm thấy dữ liệu phù hợp');
});

test('index datatable returns structured json response when requested via ajax', function () {
    TempleEventCategory::create([
        'code' => 'TEC-JSON-001',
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
                    'code',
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
    expect($response->json('data.0.detail_url'))->toBe(route('admin.temple-event-category.detail', 'TEC-JSON-001'));
});
