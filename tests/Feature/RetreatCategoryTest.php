<?php

use App\Models\RetreatCategory;
use App\Models\TempleRetreat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists retreat categories successfully', function () {
    RetreatCategory::create([
        'code' => 'RC-TEST-001',
        'slug' => 'khoa-tu-mua-he',
        'retreat_category_name' => 'Khóa Tu Mùa Hè',
        'description' => 'Mô tả các khóa tu mùa hè cho thanh thiếu niên',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.retreat-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Khóa Tu Mùa Hè');
    $response->assertSee('RC-TEST-001');
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    RetreatCategory::create([
        'code' => 'RC-JSON-001',
        'slug' => 'khoa-tu-mot-ngay',
        'retreat_category_name' => 'Khóa Tu Một Ngày',
        'is_active' => 1,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.retreat-category.index', ['format' => 'json']));

    $response->assertStatus(200);
    $response->assertJsonStructure([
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
        'code',
        'retreat_category_name',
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
    $response = $this->get(route('admin.retreat-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Danh mục khóa tu');
});

test('store action creates a new retreat category', function () {
    $payload = [
        'retreat_category_name' => 'Khóa Tu Xuất Gia Gieo Duyên',
        'display_order' => 3,
        'is_active' => 1,
    ];

    $response = $this->post(route('admin.retreat-category.store'), $payload);

    $category = RetreatCategory::where('retreat_category_name', 'Khóa Tu Xuất Gia Gieo Duyên')->first();

    expect($category)->not->toBeNull();
    expect($category->code)->not->toBeNull();
    expect(Str::isUuid($category->code))->toBeFalse();
    expect($category->display_order)->toBe(3);
    expect($category->is_active)->toBe(1);

    $response->assertRedirect(route('admin.retreat-category.detail', $category->code));
});

test('detail page renders successfully for existing retreat category', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-DETAIL-001',
        'slug' => 'khoa-tu-bat-quan-trai',
        'retreat_category_name' => 'Khóa Tu Bát Quan Trai',
        'is_active' => 1,
        'display_order' => 4,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.retreat-category.detail', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Khóa Tu Bát Quan Trai');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee($this->user->username);
});

test('update action detects unchanged data and returns info toast', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-DIRTY-001',
        'slug' => 'khoa-tu-thien',
        'retreat_category_name' => 'Khóa Tu Thiền',
        'is_active' => 1,
        'display_order' => 5,
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_name' => 'Khóa Tu Thiền',
        'display_order' => 5,
        'is_active' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.retreat-category.update', $category->code), $payload);

    $response->assertRedirect(route('admin.retreat-category.detail', $category->code));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action modifies retreat category and increments version', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-UPDATE-001',
        'slug' => 'khoa-tu-cu-si',
        'retreat_category_name' => 'Khóa Tu Cư Sĩ',
        'is_active' => 1,
        'display_order' => 6,
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_name' => 'Khóa Tu Cư Sĩ Mở Rộng',
        'display_order' => 6,
        'is_active' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.retreat-category.update', $category->code), $payload);

    $category->refresh();

    expect($category->retreat_category_name)->toBe('Khóa Tu Cư Sĩ Mở Rộng');
    expect($category->version)->toBe(2);

    $response->assertRedirect(route('admin.retreat-category.detail', $category->code));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Cập nhật danh mục khóa tu thành công.',
    ]);
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-LOCK-001',
        'slug' => 'khoa-tu-khoa-dong',
        'retreat_category_name' => 'Khóa Tu Khóa Đồng',
        'is_active' => 1,
        'display_order' => 7,
        'version' => 2,
    ]);

    $payload = [
        'retreat_category_name' => 'Khóa Tu Mới Cập Nhật',
        'display_order' => 7,
        'is_active' => 1,
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.retreat-category.update', $category->code), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);

    $category->refresh();
    expect($category->retreat_category_name)->toBe('Khóa Tu Khóa Đồng');
    expect($category->version)->toBe(2);
});

test('confirmDelete page displays cascade warnings when retreat category contains retreats', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-CASCADE-001',
        'slug' => 'khoa-tu-tong-hop',
        'retreat_category_name' => 'Khóa Tu Tổng Hợp',
        'is_active' => 1,
        'display_order' => 8,
        'version' => 1,
    ]);

    TempleRetreat::create([
        'code' => 'RET-CAS-001',
        'retreat_category_id' => $category->id,
        'retreat_name' => 'Khóa Tu Mùa Thu 2026',
        'slug' => 'khoa-tu-mua-thu-2026',
        'content' => 'Nội dung chi tiết',
        'start_time' => now()->addDays(5),
        'end_time' => now()->addDays(7),
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.retreat-category.confirmDelete', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Danh mục đang chứa khóa tu!');
    $response->assertSee('Khóa Tu Mùa Thu 2026');
    $response->assertSee('DELETE PERMANENT');
});

test('destroy action soft-deletes retreat category and cascades to child retreats', function () {
    $category = RetreatCategory::create([
        'code' => 'RC-DEL-001',
        'slug' => 'khoa-tu-can-xoa',
        'retreat_category_name' => 'Khóa Tu Cần Xóa',
        'is_active' => 1,
        'display_order' => 9,
        'version' => 1,
    ]);

    $retreat = TempleRetreat::create([
        'code' => 'RET-DEL-001',
        'retreat_category_id' => $category->id,
        'retreat_name' => 'Khóa Tu Con Cần Xóa',
        'slug' => 'khoa-tu-con-can-xoa',
        'content' => 'Nội dung chi tiết',
        'start_time' => now()->addDays(1),
        'end_time' => now()->addDays(2),
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.retreat-category.delete', $category->code));

    $response->assertRedirect(route('admin.retreat-category.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa danh mục khóa tu thành công.',
    ]);

    expect(RetreatCategory::find($category->id))->toBeNull();
    expect(RetreatCategory::withTrashed()->find($category->id))->not->toBeNull();

    expect(TempleRetreat::find($retreat->id))->toBeNull();
    expect(TempleRetreat::withTrashed()->find($retreat->id))->not->toBeNull();
});

test('store action auto increments display_order when left empty', function () {
    RetreatCategory::create([
        'code' => 'RC-EXIST-010',
        'slug' => 'danh-muc-co-san',
        'retreat_category_name' => 'Danh Mục Khóa Tu Có Sẵn',
        'display_order' => 10,
        'is_active' => 1,
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_name' => 'Danh Mục Khóa Tu Tự Tăng Thứ Tự',
        'is_active' => 1,
        'display_order' => null,
    ];

    $response = $this->post(route('admin.retreat-category.store'), $payload);

    $category = RetreatCategory::where('retreat_category_name', 'Danh Mục Khóa Tu Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
    $response->assertRedirect(route('admin.retreat-category.detail', $category->code));
});

test('store and update action allow duplicate display_order without error', function () {
    RetreatCategory::create([
        'code' => 'RC-EXIST-008',
        'slug' => 'danh-muc-trung-thu-tu',
        'retreat_category_name' => 'Danh Mục Trùng Thứ Tự 8',
        'display_order' => 8,
        'is_active' => 1,
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_name' => 'Danh Mục Khóa Tu Cùng Thứ Tự 8',
        'is_active' => 1,
        'display_order' => 8,
    ];

    $response = $this->post(route('admin.retreat-category.store'), $payload);

    $newCategory = RetreatCategory::where('retreat_category_name', 'Danh Mục Khóa Tu Cùng Thứ Tự 8')->first();

    expect($newCategory)->not->toBeNull();
    expect($newCategory->display_order)->toBe(8);
    $response->assertRedirect(route('admin.retreat-category.detail', $newCategory->code));
});
