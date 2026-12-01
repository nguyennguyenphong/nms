<?php

use App\Models\ActivityLog;
use App\Models\DharmaVoice;
use App\Models\DharmaVoiceCategory;
use App\Models\Monastic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = DharmaVoiceCategory::create([
        'code' => 'DVC-PARENT-001',
        'slug' => 'kinh-nikaya',
        'dharma_category_name' => 'Kinh Nikaya',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists dharma voices successfully', function () {
    DharmaVoice::create([
        'code' => 'DV-LIST-001',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Về Vô Thường',
        'slug' => 'bai-giang-ve-vo-thuong',
        'description' => 'Tóm tắt bài giảng về tính vô thường của vạn pháp',
        'content' => '<p>Nội dung chi tiết bài giảng Phật học</p>',
        'type' => 'video',
        'media_url' => 'https://www.youtube.com/watch?v=sample123',
        'duration' => 3600,
        'view_count' => 150,
        'is_featured' => 1,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice.index'));

    $response->assertStatus(200);
    $response->assertSee('Bài Giảng Về Vô Thường');
    $response->assertSee('DV-LIST-001');
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    DharmaVoice::create([
        'code' => 'DV-JSON-001',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng JSON DataTable',
        'slug' => 'bai-giang-json-datatable',
        'type' => 'audio',
        'media_url' => 'https://example.com/audio/sample.mp3',
        'duration' => 1800,
        'view_count' => 45,
        'is_featured' => 0,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.dharma-voice.index', ['format' => 'json']));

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
        'title',
        'type',
        'media_url',
        'duration',
        'duration_formatted',
        'view_count',
        'is_featured',
        'status',
        'status_label',
        'status_badge',
        'category_name',
        'category_code',
        'detail_url',
        'category_url',
        'created_at_formatted',
        'updated_at_formatted',
    ]);
});

test('create page renders successfully without audit sections', function () {
    $response = $this->get(route('admin.dharma-voice.create'));

    $response->assertStatus(200);
    $response->assertSee('Thêm bài giảng pháp âm mới');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertSee('data-editor-mode="basic"', false);
});

test('store action creates a new dharma voice with auto-generated code and slug', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Giáo Lý Bát Chánh Đạo',
        'slug' => '',
        'description' => 'Tóm lược con đường tám nhánh đưa đến giải thoát',
        'content' => '<p>Chi tiết bài thuyết giảng Bát Chánh Đạo</p>',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=batchanhdao',
        'duration' => 5400,
        'is_featured' => 1,
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Giáo Lý Bát Chánh Đạo')->first();

    expect($voice)->not->toBeNull();
    expect($voice->code)->not->toBeNull();
    expect(Str::isUuid($voice->code))->toBeFalse();
    expect($voice->slug)->toBe('giao-ly-bat-chanh-dao');
    expect($voice->content)->toBe('<p>Chi tiết bài thuyết giảng Bát Chánh Đạo</p>');
    expect($voice->version)->toBe(1);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action handles media_file upload successfully and sets media_url to storage path', function () {
    Storage::fake('public');

    $audioFile = UploadedFile::fake()->create('lecture.mp3', 1024, 'audio/mpeg');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Tải Lên Tệp Tin MP3',
        'type' => 'audio',
        'media_file' => $audioFile,
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Bài Giảng Tải Lên Tệp Tin MP3')->first();

    expect($voice)->not->toBeNull();
    expect($voice->media_url)->toStartWith('storage/dharma-voices/media/');
    Storage::disk('public')->assertExists(Str::after($voice->media_url, 'storage/'));

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));
});

test('store action handles thumbnail upload successfully', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('thumbnail.jpg', 800, 600);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Có Hình Đại Diện',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sampleimage',
        'status' => 'published',
        'thumbnail' => $file,
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Bài Giảng Có Hình Đại Diện')->first();

    expect($voice)->not->toBeNull();
    expect($voice->thumbnail)->not->toBeNull();
    Storage::disk('public')->assertExists(Str::after($voice->thumbnail, 'storage/'));

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('detail page renders successfully for existing dharma voice with audit info', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-DETAIL-001',
        'category_id' => $this->category->id,
        'title' => 'Pháp Thoại Buổi Chiều',
        'slug' => 'phap-thoai-buoi-chieu',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=afternoon',
        'status' => 'published',
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.dharma-voice.detail', $voice->code));

    $response->assertStatus(200);
    $response->assertSee('Pháp Thoại Buổi Chiều');
    $response->assertSee('DV-DETAIL-001');
    $response->assertSee('Thông tin lưu trữ hệ thống');
    $response->assertSee($this->user->username);
});

test('update action detects unchanged data and returns info toast', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-UNCHANGED-001',
        'category_id' => $this->category->id,
        'title' => 'Không Có Gì Thay Đổi',
        'slug' => 'khong-co-gi-thay-doi',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=unchanged',
        'status' => 'published',
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Không Có Gì Thay Đổi',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=unchanged',
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice.update', $voice->code), $payload);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));
    $response->assertSessionHas('toast', [
        'type' => 'info',
        'message' => 'Không có dữ liệu nào thay đổi.',
    ]);
});

test('update action modifies voice, regenerates slug on title change, and increments version', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-UPDATE-001',
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Ban Đầu',
        'slug' => 'tieu-de-ban-dau',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=oldurl',
        'status' => 'draft',
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Mới Đã Cập Nhật',
        'slug' => '',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=newurl',
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice.update', $voice->code), $payload);

    $voice->refresh();

    expect($voice->title)->toBe('Tiêu Đề Mới Đã Cập Nhật');
    expect($voice->slug)->toBe('tieu-de-moi-da-cap-nhat');
    expect($voice->media_url)->toBe('https://youtube.com/watch?v=newurl');
    expect($voice->status)->toBe('published');
    expect($voice->version)->toBe(2);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Cập nhật bài pháp âm thành công.',
    ]);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-LOCK-001',
        'category_id' => $this->category->id,
        'title' => 'Concurrency Voice',
        'slug' => 'concurrency-voice',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=lock',
        'status' => 'published',
        'version' => 2,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Xung Đột',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=lock',
        'status' => 'published',
        'version' => 1, // Stale version
    ];

    $response = $this->put(route('admin.dharma-voice.update', $voice->code), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('toast', [
        'type' => 'danger',
        'message' => 'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.',
    ]);
});

test('confirm delete page renders delete confirmation with DELETE PERMANENT', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-CONFIRM-001',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Sắp Bị Xóa',
        'slug' => 'bai-giang-sap-bi-xoa',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=deleteconfirm',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice.confirmDelete', $voice->code));

    $response->assertStatus(200);
    $response->assertSee('Bài Giảng Sắp Bị Xóa');
    $response->assertSee('DELETE PERMANENT');
});

test('delete action soft deletes voice', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-DEL-001',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Bị Xóa Mềm',
        'slug' => 'bai-giang-bi-xoa-mem',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=softdelete',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.dharma-voice.delete', $voice->code));

    $voice->refresh();

    expect($voice->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.dharma-voice.index'));
    $response->assertSessionHas('toast', [
        'type' => 'success',
        'message' => 'Xóa bài pháp âm thành công.',
    ]);

    // Verify activity log recorded soft delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('editor image upload resolves DharmaVoice model and stores image in public disk', function () {
    Storage::fake('public');

    // Run ModelSeeder to ensure 'models' table has 'DharmaVoice'
    $this->seed(\Database\Seeders\ModelSeeder::class);

    $file = UploadedFile::fake()->image('dharma_lecture.jpg', 600, 400);

    $response = $this->withHeaders([
        'referer' => 'http://localhost/admin/dharma-voice/create',
    ])->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'uploaded',
        'url',
    ]);
    expect($response->json('uploaded'))->toBe(1);
});

test('category select in dharma voice form excludes hidden categories', function () {
    $hiddenCategory = DharmaVoiceCategory::create([
        'code' => 'DVC-HIDDEN-001',
        'dharma_category_name' => 'Danh Mục Pháp Âm Đã Bị Ẩn',
        'slug' => 'danh-muc-phap-am-da-bi-an',
        'is_active' => 0,
        'display_order' => 99,
        'version' => 1,
    ]);

    $responseCreate = $this->get(route('admin.dharma-voice.create'));
    $responseCreate->assertStatus(200);
    $responseCreate->assertSee('Kinh Nikaya');
    $responseCreate->assertDontSee('Danh Mục Pháp Âm Đã Bị Ẩn');

    $voice = DharmaVoice::create([
        'code' => 'DV-TEST-HIDDEN-CAT',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Kiểm Tra Danh Mục Ẩn',
        'slug' => 'bai-giang-kiem-tra-danh-muc-an',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=samplehidden',
        'status' => 'published',
        'version' => 1,
    ]);

    $responseEdit = $this->get(route('admin.dharma-voice.detail', $voice->code));
    $responseEdit->assertStatus(200);
    $responseEdit->assertSee('Kinh Nikaya');
    $responseEdit->assertDontSee('Danh Mục Pháp Âm Đã Bị Ẩn');
});

test('store action supports custom monastic speaker name when monastic has no account', function () {
    $payload = [
        'category_id' => $this->category->id,
        'has_account' => 0,
        'monastic_name' => 'Thượng tọa Thích Tuệ Hải',
        'title' => 'Bài Giảng Thuyết Pháp Khách Mời',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sampleguest',
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Bài Giảng Thuyết Pháp Khách Mời')->first();

    expect($voice)->not->toBeNull();
    expect($voice->monastic_id)->toBeNull();
    expect($voice->monastic_name)->toBe('Thượng tọa Thích Tuệ Hải');

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action switches from account to custom speaker name', function () {
    $voice = DharmaVoice::create([
        'code' => 'DV-SPEAKER-SWITCH-001',
        'category_id' => $this->category->id,
        'monastic_id' => null,
        'monastic_name' => 'Đại đức Thích Trí Siêu',
        'title' => 'Chuyển Đổi Giảng Sư',
        'slug' => 'chuyen-doi-giang-su',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=switchspeaker',
        'status' => 'published',
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'has_account' => 0,
        'monastic_name' => 'Hòa thượng Thích Thanh Từ',
        'title' => 'Chuyển Đổi Giảng Sư',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=switchspeaker',
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice.update', $voice->code), $payload);

    $voice->refresh();

    expect($voice->monastic_name)->toBe('Hòa thượng Thích Thanh Từ');
    expect($voice->version)->toBe(2);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('create page renders monastic account selection radio options with default no account', function () {
    $response = $this->get(route('admin.dharma-voice.create'));

    $response->assertStatus(200);
    $response->assertSee('Có tài khoản');
    $response->assertSee('Chưa có tài khoản');
    $response->assertSee("hasAccount: '0'", false);
    $response->assertSee('name="monastic_name"', false);
    $response->assertSee('name="has_account"', false);
});

test('create page renders empty monastics warning message when no monastic exists', function () {
    // Delete any monastic records to ensure empty state
    Monastic::query()->forceDelete();

    $response = $this->get(route('admin.dharma-voice.create'));

    $response->assertStatus(200);
    $response->assertSee('Không có tài khoản tăng đoàn', false);
});

test('create page renders monastic options when monastics exist in database', function () {
    $monastic = Monastic::create([
        'code' => 'MON-'.Str::upper(Str::random(8)),
        'dharma_name' => 'Thích Thiện Nhã',
        'gender' => 'male',
        'rank_title' => 'Đại đức',
        'is_current' => 1,
        'is_published' => 1,
        'display_order' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice.create'));

    $response->assertStatus(200);
    $response->assertSee('Thích Thiện Nhã');
    $response->assertSee((string) $monastic->id);
});

test('update action replaces uploaded media_file with new uploaded media_file', function () {
    Storage::fake('public');

    $voice = DharmaVoice::create([
        'code' => 'DV-REPLACE-MEDIA-001',
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Cập Nhật Media File',
        'slug' => 'bai-giang-cap-nhat-media-file',
        'type' => 'audio',
        'media_url' => 'storage/dharma-voices/media/old_lecture.mp3',
        'status' => 'published',
        'version' => 1,
    ]);

    $newAudioFile = UploadedFile::fake()->create('new_lecture.mp3', 2048, 'audio/mpeg');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Cập Nhật Media File',
        'type' => 'audio',
        'media_file' => $newAudioFile,
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice.update', $voice->code), $payload);

    $voice->refresh();

    expect($voice->media_url)->toStartWith('storage/dharma-voices/media/');
    expect($voice->media_url)->not->toBe('storage/dharma-voices/media/old_lecture.mp3');
    Storage::disk('public')->assertExists(Str::after($voice->media_url, 'storage/'));

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));
});

test('store action creates dharma voice without media_url or media_file', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Không Có Tệp Media',
        'type' => 'text',
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Bài Giảng Không Có Tệp Media')->first();

    expect($voice)->not->toBeNull();
    expect($voice->media_url)->toBeNull();

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->code));

    // Verify index page loads without TypeError
    $indexResponse = $this->get(route('admin.dharma-voice.index'));
    $indexResponse->assertStatus(200);
    $indexResponse->assertSee('Bài Giảng Không Có Tệp Media');

    // Verify detail page loads without TypeError
    $detailResponse = $this->get(route('admin.dharma-voice.detail', $voice->code));
    $detailResponse->assertStatus(200);
});
