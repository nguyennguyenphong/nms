<?php

use App\Models\ActivityLog;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists scripture categories successfully', function () {
    TempleScriptureCategory::create([
        'code' => 'TSC-TEST-001',
        'slug' => 'kinh-tang-nikaya',
        'scripture_category_name' => 'Kinh Tạng Nikaya',
        'description' => 'Mô tả bộ kinh tạng Nikaya',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Kinh Tạng Nikaya');
    $response->assertSee('TSC-TEST-001');
});

test('index returns json datatable response when requested via ajax or query format=json', function () {
    TempleScriptureCategory::create([
        'code' => 'TSC-AJAX-001',
        'slug' => 'kinh-dai-thua',
        'scripture_category_name' => 'Kinh Đại Thừa',
        'description' => 'Các kinh điển Đại thừa Phật giáo',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-scripture-category.index', ['format' => 'json']));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data',
        'recordsTotal',
        'recordsFiltered',
        'meta',
    ]);
});

test('create page renders successfully without showing audit storage information', function () {
    $response = $this->get(route('admin.temple-scripture-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo danh mục kinh sách');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
});

test('store action creates a new scripture category and records audit observer', function () {
    $payload = [
        'scripture_category_name' => 'Kinh Hoa Nghiêm',
        'description' => 'Bộ kinh Hoa Nghiêm Đại Thừa',
        'is_active' => 1,
        'display_order' => 5,
    ];

    $response = $this->post(route('admin.temple-scripture-category.store'), $payload);

    $category = TempleScriptureCategory::where('scripture_category_name', 'Kinh Hoa Nghiêm')->first();

    expect($category)->not->toBeNull();
    expect($category->code)->not->toBeNull();
    expect(Str::isUuid($category->code))->toBeFalse();
    expect($category->slug)->toBe('kinh-hoa-nghiem');
    expect($category->display_order)->toBe(5);
    expect($category->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-scripture-category.store'), [
        'scripture_category_name' => '',
        'is_active' => 1,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['scripture_category_name']);
});

test('store action auto increments display_order when left empty', function () {
    TempleScriptureCategory::create([
        'code' => 'TSC-EXIST-001',
        'slug' => 'danh-muc-co-san',
        'scripture_category_name' => 'Danh Mục Có Sẵn',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'scripture_category_name' => 'Danh Mục Tự Tăng Thứ Tự',
        'is_active' => 1,
        'display_order' => null,
    ];

    $response = $this->post(route('admin.temple-scripture-category.store'), $payload);

    $category = TempleScriptureCategory::where('scripture_category_name', 'Danh Mục Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->code));
});

test('store and update action allow duplicate display_order without error', function () {
    TempleScriptureCategory::create([
        'code' => 'TSC-EXIST-002',
        'slug' => 'danh-muc-trung-thu-tu',
        'scripture_category_name' => 'Danh Mục Trùng Thứ Tự',
        'display_order' => 8,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'scripture_category_name' => 'Danh Mục Cùng Thứ Tự 8',
        'is_active' => 1,
        'display_order' => 8,
    ];

    $response = $this->post(route('admin.temple-scripture-category.store'), $payload);

    $newCategory = TempleScriptureCategory::where('scripture_category_name', 'Danh Mục Cùng Thứ Tự 8')->first();

    expect($newCategory)->not->toBeNull();
    expect($newCategory->display_order)->toBe(8);
    $response->assertRedirect(route('admin.temple-scripture-category.detail', $newCategory->code));
});

test('detail page renders successfully via get request', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-002',
        'slug' => 'kinh-trung-bo',
        'scripture_category_name' => 'Kinh Trung Bộ',
        'description' => 'Mô tả kinh Trung Bộ',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture-category.detail', $category->code));
    $response->assertStatus(200);
    $response->assertSee('Kinh Trung Bộ');
    $response->assertSee('TSC-TEST-002');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee('Xóa');
});

test('update action modifies category and records audit observer', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-003',
        'slug' => 'kinh-truong-bo-goc',
        'scripture_category_name' => 'Kinh Trường Bộ Gốc',
        'description' => 'Mô tả ban đầu',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ]);

    $payload = [
        'scripture_category_name' => 'Kinh Trường Bộ Cập Nhật',
        'slug' => 'kinh-truong-bo-cap-nhat',
        'description' => 'Mô tả đã thay đổi',
        'is_active' => 1,
        'display_order' => 4,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture-category.update', $category->code), $payload);

    $category->refresh();

    expect($category->scripture_category_name)->toBe('Kinh Trường Bộ Cập Nhật');
    expect($category->slug)->toBe('kinh-truong-bo-cap-nhat');
    expect($category->description)->toBe('Mô tả đã thay đổi');
    expect($category->display_order)->toBe(4);
    expect($category->version)->toBe(2);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->code));

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action returns info toast when no fields are modified', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-004',
        'slug' => 'kinh-tuong-ung',
        'scripture_category_name' => 'Kinh Tương Ưng',
        'description' => 'Mô tả không đổi',
        'is_active' => true,
        'display_order' => 5,
        'version' => 1,
    ]);

    $payload = [
        'scripture_category_name' => 'Kinh Tương Ưng',
        'slug' => 'kinh-tuong-ung',
        'description' => 'Mô tả không đổi',
        'is_active' => 1,
        'display_order' => 5,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture-category.update', $category->code), $payload);

    $category->refresh();
    expect($category->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-scripture-category.detail', $category->code));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action fails with concurrency exception when version is mismatched', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-005',
        'slug' => 'kinh-tang-chi',
        'scripture_category_name' => 'Kinh Tăng Chi',
        'description' => 'Mô tả',
        'is_active' => true,
        'display_order' => 6,
        'version' => 2,
    ]);

    $payload = [
        'scripture_category_name' => 'Kinh Tăng Chi Xung Đột',
        'slug' => 'kinh-tang-chi-xung-dot',
        'description' => 'Mô tả mới',
        'is_active' => 1,
        'display_order' => 6,
        'version' => 1, // Mismatched version
    ];

    $response = $this->put(route('admin.temple-scripture-category.update', $category->code), $payload);

    $category->refresh();
    expect($category->version)->toBe(2);
    expect($category->scripture_category_name)->toBe('Kinh Tăng Chi');

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);
});

test('confirm delete page renders successfully with confirmation warning', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-006',
        'slug' => 'kinh-tieu-bo',
        'scripture_category_name' => 'Kinh Tiểu Bộ',
        'description' => 'Mô tả',
        'is_active' => true,
        'display_order' => 7,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture-category.confirmDelete', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Kinh Tiểu Bộ');
    $response->assertSee('TSC-TEST-006');
    $response->assertSee('DELETE PERMANENT');
});

test('delete action soft deletes category and unlinks child categories and records audit observer', function () {
    $category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-007',
        'slug' => 'danh-muc-xoa',
        'scripture_category_name' => 'Danh Mục Chuẩn Bị Xóa',
        'description' => 'Mô tả',
        'is_active' => true,
        'display_order' => 8,
        'version' => 1,
    ]);

    $childCategory = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-007-CHILD',
        'parent_id' => $category->id,
        'slug' => 'danh-muc-con',
        'scripture_category_name' => 'Danh Mục Con',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-scripture-category.delete', $category->code));

    $category->refresh();
    expect($category->deleted_at)->not->toBeNull();

    $childCategory->refresh();
    expect($childCategory->parent_id)->toBeNull();

    $response->assertRedirect(route('admin.temple-scripture-category.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa danh mục kinh sách thành công.',
    ]);

    // Verify activity log recorded deletion
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleScriptureCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});
