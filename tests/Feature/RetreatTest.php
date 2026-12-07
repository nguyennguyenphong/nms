<?php

use App\Models\RetreatCategory;
use App\Models\TempleRetreat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = RetreatCategory::create([
        'slug' => 'khoa-tu-hoc-dao',
        'retreat_category_name' => 'Khóa Tu Học Đạo',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists retreats successfully', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu An Lạc Tháng 10',
        'slug' => 'khoa-tu-an-lac-thang-10',
        'description' => 'Mô tả khóa tu an lạc',
        'content' => 'Nội dung chi tiết thời khóa',
        'start_time' => now()->addDays(2),
        'end_time' => now()->addDays(4),
        'max_participants' => 150,
        'current_participants' => 20,
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.retreat.index'));

    $response->assertStatus(200);
    $response->assertSee('Khóa Tu An Lạc Tháng 10');
    $response->assertSee((string) $retreat->id);
})->group('legacy-blade');

test('index returns json datatable response when requested via ajax or query parameter', function () {
    TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu JSON DataTable',
        'slug' => 'khoa-tu-json-datatable',
        'content' => 'Nội dung chi tiết',
        'start_time' => now()->addDays(1),
        'end_time' => now()->addDays(3),
        'max_participants' => 100,
        'current_participants' => 10,
        'fee_amount' => 50000,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.retreat.index', ['format' => 'json']));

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
        'id',
        'retreat_name',
        'start_time',
        'end_time',
        'start_time_formatted',
        'end_time_formatted',
        'created_at_formatted',
        'updated_at_formatted',
        'max_participants',
        'current_participants',
        'fee_amount',
        'status',
        'status_label',
        'status_badge',
        'category_name',
        'category_id',
        'detail_url',
        'category_url',
    ]);
});

test('create page renders successfully with categories', function () {
    $response = $this->get(route('admin.retreat.create'));

    $response->assertStatus(200);
    $response->assertSee('Thêm khóa tu mới');
    $response->assertSee('Khóa Tu Học Đạo');
})->group('legacy-blade');

test('store action creates a new retreat', function () {
    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Tuổi Trẻ Hướng Phật',
        'slug' => 'khoa-tu-tuoi-tre-huong-phat',
        'description' => 'Khóa tu cho thanh thiếu niên',
        'content' => 'Lịch trình chi tiết các hoạt động',
        'start_time' => now()->addDays(10)->toDateTimeString(),
        'end_time' => now()->addDays(12)->toDateTimeString(),
        'max_participants' => 80,
        'current_participants' => 0,
        'fee_amount' => 0,
        'status' => 'published',
    ];

    $response = $this->post(route('admin.retreat.store'), $payload);

    $retreat = TempleRetreat::where('retreat_name', 'Khóa Tu Tuổi Trẻ Hướng Phật')->first();

    expect($retreat)->not->toBeNull();
    expect($retreat->id)->not->toBeNull();
    expect(Str::isUuid($retreat->id))->toBeFalse();
    expect($retreat->slug)->toBe('khoa-tu-tuoi-tre-huong-phat');
    expect($retreat->version)->toBe(1);

    $response->assertRedirect(route('admin.retreat.index'));
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.retreat.store'), [
        'retreat_name' => '',
        'start_time' => '',
        'end_time' => '',
    ]);

    $response->assertSessionHasErrors(['retreat_name', 'retreat_category_id', 'content', 'start_time', 'end_time', 'fee_amount', 'status']);
});

test('store action automatically generates slug when slug is omitted', function () {
    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Tự Động Tạo Slug',
        'content' => 'Nội dung chi tiết',
        'start_time' => now()->addDays(5)->toDateTimeString(),
        'end_time' => now()->addDays(7)->toDateTimeString(),
        'fee_amount' => 0,
        'status' => 'published',
    ];

    $response = $this->post(route('admin.retreat.store'), $payload);

    $retreat = TempleRetreat::where('retreat_name', 'Khóa Tu Tự Động Tạo Slug')->first();

    expect($retreat)->not->toBeNull();
    expect($retreat->slug)->toBe('khoa-tu-tu-dong-tao-slug');
    $response->assertRedirect(route('admin.retreat.index'));
});

test('update action automatically regenerates slug when title changes without custom slug', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Tên Cũ',
        'slug' => 'khoa-tu-ten-cu',
        'content' => 'Nội dung khóa tu chi tiết',
        'start_time' => now()->addDays(5),
        'end_time' => now()->addDays(7),
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Tên Mới 2026',
        'slug' => '',
        'content' => 'Nội dung khóa tu chi tiết',
        'start_time' => now()->addDays(5)->toDateTimeString(),
        'end_time' => now()->addDays(7)->toDateTimeString(),
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.retreat.update', $retreat->id), $payload);

    $retreat->refresh();
    expect($retreat->slug)->toBe('khoa-tu-ten-moi-2026');
});

test('detail page renders successfully for existing retreat', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Chi Tiết',
        'slug' => 'khoa-tu-chi-tiet',
        'content' => 'Nội dung khóa tu chi tiết',
        'start_time' => now()->addDays(5),
        'end_time' => now()->addDays(7),
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.retreat.detail', $retreat->id));

    $response->assertStatus(200);
    $response->assertSee('Khóa Tu Chi Tiết');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee($this->user->username);
})->group('legacy-blade');

test('update action detects unchanged data and returns info toast', function () {
    $start = now()->addDays(3)->setSecond(0);
    $end = now()->addDays(5)->setSecond(0);

    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Không Thay Đổi',
        'slug' => 'khoa-tu-khong-thay-doi',
        'description' => 'Mô tả nguyên bản',
        'content' => 'Nội dung nguyên bản',
        'start_time' => $start,
        'end_time' => $end,
        'max_participants' => 100,
        'current_participants' => 10,
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Không Thay Đổi',
        'slug' => 'khoa-tu-khong-thay-doi',
        'description' => 'Mô tả nguyên bản',
        'content' => 'Nội dung nguyên bản',
        'start_time' => $start->toDateTimeString(),
        'end_time' => $end->toDateTimeString(),
        'max_participants' => 100,
        'current_participants' => 10,
        'fee_amount' => 0,
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.retreat.update', $retreat->id), $payload);

    $response->assertRedirect(route('admin.retreat.detail', $retreat->id));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action modifies retreat and increments version', function () {
    $start = now()->addDays(3)->setSecond(0);
    $end = now()->addDays(5)->setSecond(0);

    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Cần Cập Nhật',
        'slug' => 'khoa-tu-can-cap-nhat',
        'content' => 'Nội dung cũ',
        'start_time' => $start,
        'end_time' => $end,
        'fee_amount' => 0,
        'status' => 'draft',
        'version' => 1,
    ]);

    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Đã Cập Nhật',
        'slug' => 'khoa-tu-da-cap-nhat',
        'content' => 'Nội dung mới hoàn toàn',
        'start_time' => $start->toDateTimeString(),
        'end_time' => $end->toDateTimeString(),
        'fee_amount' => 100000,
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.retreat.update', $retreat->id), $payload);

    $retreat->refresh();

    expect($retreat->retreat_name)->toBe('Khóa Tu Đã Cập Nhật');
    expect($retreat->status)->toBe('published');
    expect((float) $retreat->fee_amount)->toBe((float) 100000);
    expect($retreat->version)->toBe(2);

    $response->assertRedirect(route('admin.retreat.detail', $retreat->id));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Cập nhật khóa tu thành công.',
    ]);
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $start = now()->addDays(3)->setSecond(0);
    $end = now()->addDays(5)->setSecond(0);

    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Version Lock',
        'slug' => 'khoa-tu-version-lock',
        'content' => 'Nội dung',
        'start_time' => $start,
        'end_time' => $end,
        'fee_amount' => 0,
        'status' => 'draft',
        'version' => 2,
    ]);

    $payload = [
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Thay Đổi Khi Conflict',
        'slug' => 'khoa-tu-version-lock',
        'content' => 'Nội dung',
        'start_time' => $start->toDateTimeString(),
        'end_time' => $end->toDateTimeString(),
        'fee_amount' => 0,
        'status' => 'draft',
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.retreat.update', $retreat->id), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);

    $retreat->refresh();
    expect($retreat->retreat_name)->toBe('Khóa Tu Version Lock');
    expect($retreat->version)->toBe(2);
});

test('confirmDelete page renders successfully', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Xác Nhận Xóa',
        'slug' => 'khoa-tu-xac-nhan-xoa',
        'content' => 'Nội dung',
        'start_time' => now()->addDays(1),
        'end_time' => now()->addDays(2),
        'fee_amount' => 0,
        'status' => 'draft',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.retreat.confirmDelete', $retreat->id));

    $response->assertStatus(200);
    $response->assertSee('Khóa Tu Xác Nhận Xóa');
    $response->assertSee('DELETE PERMANENT');
})->group('legacy-blade');

test('destroy action soft-deletes retreat safely', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Khóa Tu Sẽ Bị Xóa',
        'slug' => 'khoa-tu-se-bi-xoa',
        'content' => 'Nội dung',
        'start_time' => now()->addDays(1),
        'end_time' => now()->addDays(2),
        'fee_amount' => 0,
        'status' => 'draft',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.retreat.delete', $retreat->id));

    $response->assertRedirect(route('admin.retreat.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa khóa tu thành công.',
    ]);

    expect(TempleRetreat::find($retreat->id))->toBeNull();
    expect(TempleRetreat::withTrashed()->find($retreat->id))->not->toBeNull();
});

test('datatable search works across text, category, numeric, and status', function () {
    $retreat = TempleRetreat::create([
        'retreat_category_id' => $this->category->id,
        'retreat_name' => 'Thiền Định Sâu',
        'slug' => 'thien-dinh-sau',
        'content' => 'Học thiền Vipassana',
        'start_time' => now()->addDays(10),
        'end_time' => now()->addDays(12),
        'fee_amount' => 150000,
        'max_participants' => 50,
        'status' => 'published',
        'version' => 1,
    ]);

    // Search by text in retreat_name
    $response = $this->getJson(route('admin.retreat.index', ['format' => 'json', 'search' => 'Thiền Định']));
    $response->assertStatus(200);
    expect(count($response->json('data')))->toBe(1);
    expect($response->json('data.0.id'))->toBe($retreat->id);

    $idSearchResponse = $this->getJson(route('admin.retreat.index', [
        'format' => 'json',
        'search' => (string) $retreat->id,
    ]));
    $idSearchResponse->assertOk();
    expect($idSearchResponse->json('recordsFiltered'))->toBe(1);

    // Search by numeric fee
    $response2 = $this->getJson(route('admin.retreat.index', ['format' => 'json', 'search' => '150000']));
    $response2->assertStatus(200);
    expect(count($response2->json('data')))->toBe(1);

    // Search by category name
    $response3 = $this->getJson(route('admin.retreat.index', ['format' => 'json', 'search' => 'Khóa Tu Học Đạo']));
    $response3->assertStatus(200);
    expect(count($response3->json('data')))->toBeGreaterThanOrEqual(1);
});
