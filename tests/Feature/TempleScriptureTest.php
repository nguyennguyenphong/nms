<?php

use App\Models\ActivityLog;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleScriptureCategory::create([
        'code' => 'TSC-TEST-CAT-01',
        'slug' => 'kinh-tang-nikaya',
        'scripture_category_name' => 'Kinh Tạng Nikaya',
        'description' => 'Mô tả bộ kinh tạng Nikaya',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists scriptures successfully', function () {
    TempleScripture::create([
        'code' => 'TS-TEST-001',
        'category_id' => $this->category->id,
        'title' => 'Kinh Trường Bộ (Digha Nikaya)',
        'slug' => 'kinh-truong-bo-digha-nikaya',
        'author' => 'Đức Phật Thích Ca',
        'translator' => 'HT. Thích Minh Châu',
        'summary' => 'Tóm tắt tập kinh Trường Bộ gồm 34 bài kinh dài',
        'content' => '<p>Chi tiết nội dung kinh Trường Bộ</p>',
        'is_featured' => 1,
        'is_public' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture.index'));

    $response->assertStatus(200);
    $response->assertSee('Kinh Trường Bộ (Digha Nikaya)');
    $response->assertSee('TS-TEST-001');
});

test('index returns json datatable response when requested via ajax or query format=json', function () {
    TempleScripture::create([
        'code' => 'TS-AJAX-001',
        'category_id' => $this->category->id,
        'title' => 'Kinh Trung Bộ',
        'slug' => 'kinh-trung-bo',
        'summary' => 'Tóm tắt kinh Trung Bộ',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-scripture.index', ['format' => 'json']));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data',
        'recordsTotal',
        'recordsFiltered',
        'meta',
    ]);
});

test('create page renders successfully without showing audit storage information', function () {
    $response = $this->get(route('admin.temple-scripture.create'));

    $response->assertStatus(200);
    $response->assertSee('Thêm kinh sách mới');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
});

test('store action creates a new scripture with auto-generated code and version 1 and records audit observer', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Tương Ưng Bộ (Samyutta Nikaya)',
        'author' => 'Đức Phật',
        'translator' => 'HT. Thích Minh Châu',
        'summary' => 'Bộ kinh Tương Ưng tập hợp các bài kinh liên kết theo chủ đề',
        'content' => '<p>Nội dung chi tiết kinh Tương Ưng</p>',
        'is_featured' => 1,
        'is_public' => 1,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Tương Ưng Bộ (Samyutta Nikaya)')->first();

    expect($scripture)->not->toBeNull();
    expect($scripture->code)->not->toBeNull();
    expect(Str::isUuid($scripture->code))->toBeFalse();
    expect($scripture->slug)->toBe('kinh-tuong-ung-bo-samyutta-nikaya');
    expect($scripture->version)->toBe(1);
    expect($scripture->category_id)->toBe($this->category->id);

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action uses custom slug when provided by user', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Tăng Chi Bộ',
        'slug' => 'kinh-tang-chi-tuy-chinh-2026',
        'summary' => 'Tóm tắt kinh Tăng Chi',
        'is_featured' => 0,
        'is_public' => 1,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Tăng Chi Bộ')->first();

    expect($scripture)->not->toBeNull();
    expect($scripture->slug)->toBe('kinh-tang-chi-tuy-chinh-2026');
    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->code));
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-scripture.store'), [
        'title' => '',
        'category_id' => '',
        'summary' => '',
        'is_featured' => 1,
        'is_public' => 1,
    ]);

    $response->assertSessionHasErrors(['title', 'category_id', 'summary']);
});

test('store action handles file upload successfully', function () {
    Storage::fake('public');

    $coverFile = UploadedFile::fake()->image('cover.jpg', 600, 800);
    $pdfFile = UploadedFile::fake()->create('kinh-phap-cu.pdf', 1024, 'application/pdf');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Pháp Cú Bìa Đẹp',
        'summary' => 'Tóm tắt kinh Pháp Cú',
        'cover_image' => $coverFile,
        'pdf_url' => $pdfFile,
        'is_featured' => 1,
        'is_public' => 1,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Pháp Cú Bìa Đẹp')->first();

    expect($scripture)->not->toBeNull();
    expect($scripture->cover_image)->not->toBeNull();
    expect($scripture->pdf_url)->not->toBeNull();
    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->code));
});

test('detail page renders successfully for existing scripture with audit', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-002',
        'category_id' => $this->category->id,
        'title' => 'Kinh Bát Nhã Ba La Mật Đa',
        'slug' => 'kinh-bat-nha-ba-la-mat-da',
        'summary' => 'Tâm kinh Bát Nhã',
        'content' => '<p>Quán Tự Tại Bồ Tát hành thâm Bát nhã Ba la mật đa...</p>',
        'is_featured' => 1,
        'is_public' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture.detail', $scripture->code));

    $response->assertStatus(200);
    $response->assertSee('Kinh Bát Nhã Ba La Mật Đa');
    $response->assertSee('TS-TEST-002');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee('Xóa');
});

test('update action detects unchanged data and returns info toast', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-003',
        'category_id' => $this->category->id,
        'title' => 'Kinh Kim Cang Bát Nhã',
        'slug' => 'kinh-kim-cang-bat-nha',
        'author' => 'Đức Phật',
        'translator' => 'Cưu Ma La Thập',
        'summary' => 'Kinh Kim Cang',
        'content' => '<p>Như thị ngã văn...</p>',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Kim Cang Bát Nhã',
        'slug' => 'kinh-kim-cang-bat-nha',
        'author' => 'Đức Phật',
        'translator' => 'Cưu Ma La Thập',
        'summary' => 'Kinh Kim Cang',
        'content' => '<p>Như thị ngã văn...</p>',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->code), $payload);

    $scripture->refresh();
    expect($scripture->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->code));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action modifies scripture, regenerates slug on title change, and increments version', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-004',
        'category_id' => $this->category->id,
        'title' => 'Kinh Pháp Hoa Ban Đầu',
        'slug' => 'kinh-phap-hoa-ban-dau',
        'summary' => 'Tóm tắt kinh Pháp Hoa',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Diệu Pháp Liên Hoa Đầy Đủ',
        'summary' => 'Tóm tắt kinh Diệu Pháp Liên Hoa cập nhật',
        'is_featured' => 1,
        'is_public' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->code), $payload);

    $scripture->refresh();

    expect($scripture->title)->toBe('Kinh Diệu Pháp Liên Hoa Đầy Đủ');
    expect($scripture->slug)->toBe('kinh-dieu-phap-lien-hoa-day-du');
    expect($scripture->version)->toBe(2);
    expect((bool) $scripture->is_featured)->toBeTrue();

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->code));

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-005',
        'category_id' => $this->category->id,
        'title' => 'Kinh Lăng Nghiêm',
        'slug' => 'kinh-lang-nghiem',
        'summary' => 'Tóm tắt kinh Lăng Nghiêm',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 2,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Lăng Nghiêm Đổi Tên',
        'summary' => 'Tóm tắt',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1, // Mismatched version
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->code), $payload);

    $scripture->refresh();
    expect($scripture->version)->toBe(2);
    expect($scripture->title)->toBe('Kinh Lăng Nghiêm');

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);
});

test('confirm delete page renders delete confirmation with DELETE PERMANENT phrase', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-006',
        'category_id' => $this->category->id,
        'title' => 'Kinh Chuẩn Bị Xóa',
        'slug' => 'kinh-chuan-bi-xoa',
        'summary' => 'Tóm tắt',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture.confirmDelete', $scripture->code));

    $response->assertStatus(200);
    $response->assertSee('Kinh Chuẩn Bị Xóa');
    $response->assertSee('TS-TEST-006');
    $response->assertSee('DELETE PERMANENT');
});

test('delete action soft deletes scripture and records audit observer', function () {
    $scripture = TempleScripture::create([
        'code' => 'TS-TEST-007',
        'category_id' => $this->category->id,
        'title' => 'Kinh Sẽ Bị Xóa Mềm',
        'slug' => 'kinh-se-bi-xoa-mem',
        'summary' => 'Tóm tắt',
        'is_featured' => 0,
        'is_public' => 1,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-scripture.delete', $scripture->code));

    $scripture->refresh();
    expect($scripture->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.temple-scripture.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa kinh sách thành công.',
    ]);

    // Verify activity log recorded deletion
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('category select in scripture form excludes hidden categories', function () {
    TempleScriptureCategory::create([
        'code' => 'TSC-HIDDEN-001',
        'slug' => 'danh-muc-an',
        'scripture_category_name' => 'Danh Mục Kinh Sách Bị Ẩn',
        'is_active' => false,
        'display_order' => 99,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-scripture.create'));

    $response->assertStatus(200);
    $response->assertSee('Kinh Tạng Nikaya');
    $response->assertDontSee('Danh Mục Kinh Sách Bị Ẩn');
});
