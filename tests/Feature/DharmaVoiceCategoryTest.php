<?php

use App\Models\ActivityLog;
use App\Models\DharmaVoice;
use App\Models\DharmaVoiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists dharma voice categories successfully', function () {
    DharmaVoiceCategory::create([
        'code' => 'DVC-TEST-001',
        'slug' => 'kinh-trung-bo',
        'dharma_category_name' => 'Kinh Trung Bộ',
        'description' => 'Các bài giảng về kinh điển Nikaya',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Kinh Trung Bộ');
    $response->assertSee('DVC-TEST-001');
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    DharmaVoiceCategory::create([
        'code' => 'DVC-JSON-001',
        'slug' => 'kinh-tang-chi',
        'dharma_category_name' => 'Kinh Tăng Chi',
        'is_active' => 1,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.dharma-voice-category.index', ['format' => 'json']));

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
        'dharma_category_name',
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
    $response = $this->get(route('admin.dharma-voice-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Danh mục pháp âm');
});

test('store action creates a new dharma voice category', function () {
    $payload = [
        'dharma_category_name' => 'Kinh Pháp Cú Giảng Giải',
        'display_order' => 3,
        'is_active' => 1,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Kinh Pháp Cú Giảng Giải')->first();

    expect($category)->not->toBeNull();
    expect($category->code)->not->toBeNull();
    expect(Str::isUuid($category->code))->toBeFalse();
    expect($category->display_order)->toBe(3);
    expect((bool) $category->is_active)->toBeTrue();

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action auto-generates slug when left empty', function () {
    $payload = [
        'dharma_category_name' => 'Thiền Nguyên Thủy Vipassana',
        'slug' => '',
        'is_active' => 1,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Thiền Nguyên Thủy Vipassana')->first();

    expect($category)->not->toBeNull();
    expect($category->slug)->toBe('thien-nguyen-thuy-vipassana');
    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action auto-increments display order when not provided', function () {
    DharmaVoiceCategory::create([
        'code' => 'DVC-ORDER-001',
        'slug' => 'danh-muc-1',
        'dharma_category_name' => 'Danh Mục 1',
        'display_order' => 10,
        'is_active' => 1,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Danh Mục 2 Tự Tăng Thứ Tự',
        'display_order' => null,
        'is_active' => 1,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Danh Mục 2 Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
});

test('store action allows duplicate display order', function () {
    DharmaVoiceCategory::create([
        'code' => 'DVC-DUP-001',
        'slug' => 'danh-muc-a',
        'dharma_category_name' => 'Danh Mục A',
        'display_order' => 5,
        'is_active' => 1,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Danh Mục B Cùng Thứ Tự',
        'display_order' => 5,
        'is_active' => 1,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Danh Mục B Cùng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(5);
    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('detail page renders successfully for existing dharma voice category', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-DETAIL-001',
        'slug' => 'khoa-niem-phat',
        'dharma_category_name' => 'Khóa Niệm Phật',
        'is_active' => 1,
        'display_order' => 4,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.detail', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Khóa Niệm Phật');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee($this->user->username);
});

test('update action detects unchanged data and returns info toast', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-DIRTY-001',
        'slug' => 'thien-quan-tam',
        'dharma_category_name' => 'Thiền Quán Tâm',
        'is_active' => 1,
        'display_order' => 5,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Thiền Quán Tâm',
        'display_order' => 5,
        'is_active' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->code), $payload);

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->code));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action modifies dharma voice category and increments version', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-UPDATE-001',
        'slug' => 'khoa-tu-hoc-phat',
        'dharma_category_name' => 'Khóa Tu Học Phật',
        'is_active' => 1,
        'display_order' => 6,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Khóa Tu Học Phật Căn Bản',
        'display_order' => 6,
        'is_active' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->code), $payload);

    $category->refresh();

    expect($category->dharma_category_name)->toBe('Khóa Tu Học Phật Căn Bản');
    expect($category->version)->toBe(2);

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->code));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Cập nhật danh mục pháp âm thành công.',
    ]);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-LOCK-001',
        'slug' => 'concurrency-category',
        'dharma_category_name' => 'Concurrency Category',
        'is_active' => 1,
        'display_order' => 7,
        'version' => 2,
    ]);

    $payload = [
        'dharma_category_name' => 'Tên Mới Gây Xung Đột',
        'display_order' => 7,
        'is_active' => 1,
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->code), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);
});

test('confirm delete page renders preview of child dharma voices', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-CASCADE-001',
        'slug' => 'category-with-voices',
        'dharma_category_name' => 'Danh Mục Có Bài Giảng',
        'is_active' => 1,
        'display_order' => 8,
        'version' => 1,
    ]);

    DharmaVoice::create([
        'code' => 'DV-CHILD-001',
        'category_id' => $category->id,
        'title' => 'Bài Giảng Thuộc Danh Mục',
        'slug' => 'bai-giang-thuoc-danh-muc',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sample123',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.confirmDelete', $category->code));

    $response->assertStatus(200);
    $response->assertSee('Danh Mục Có Bài Giảng');
    $response->assertSee('Bài Giảng Thuộc Danh Mục');
    $response->assertSee('DELETE PERMANENT');
});

test('delete action soft deletes category and cascades to child voices', function () {
    $category = DharmaVoiceCategory::create([
        'code' => 'DVC-DELETE-001',
        'slug' => 'category-to-delete',
        'dharma_category_name' => 'Danh Mục Cần Xóa',
        'is_active' => 1,
        'display_order' => 9,
        'version' => 1,
    ]);

    $voice = DharmaVoice::create([
        'code' => 'DV-CASCADE-001',
        'category_id' => $category->id,
        'title' => 'Bài Giảng Sẽ Bị Xóa Mềm Kèm Theo',
        'slug' => 'bai-giang-se-bi-xoa-kem',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sample456',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.dharma-voice-category.delete', $category->code));

    $category->refresh();
    $voice->refresh();

    expect($category->deleted_at)->not->toBeNull();
    expect($voice->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.dharma-voice-category.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa danh mục pháp âm thành công.',
    ]);

    // Verify activity log recorded soft delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});
