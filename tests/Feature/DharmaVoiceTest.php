<?php

use App\Models\ActivityLog;
use App\Models\DharmaVoice;
use App\Models\DharmaVoiceCategory;
use App\Models\Monastic;
use App\Models\User;
use App\Modules\Common\Presentation\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = DharmaVoiceCategory::create([
        'slug' => 'kinh-nikaya',
        'dharma_category_name' => 'Kinh Nikaya',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists dharma voices successfully', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng Về Vô Thường',
        'slug' => 'bai-giang-ve-vo-thuong',
        'description' => 'Tóm tắt bài giảng về tính vô thường của vạn pháp',
        'content' => '<p>Nội dung chi tiết bài giảng Phật học</p>',
        'type' => 'video',
        'media_url' => 'https://www.youtube.com/watch?v=sample123',
        'duration' => 3600,
        'view_count' => 150,
        'is_featured' => true,
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice.index'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice/index')
            ->where('voices.data.0.id', $voice->id)
            ->where('voices.data.0.title', 'Bài Giảng Về Vô Thường')
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('index returns an Inertia response for XMLHttpRequest visits', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'AJAX Inertia Dharma Voice',
        'slug' => 'ajax-inertia-dharma-voice',
        'type' => 'video',
        'media_url' => 'https://www.youtube.com/watch?v=sample999',
        'status' => 'published',
        'version' => 1,
    ]);

    $inertiaVersion = app(HandleInertiaRequests::class)->version(request()) ?? '';

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $inertiaVersion,
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html, application/xhtml+xml',
    ])->get(route('admin.dharma-voice.index'));

    $response->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'admin/dharma-voice/index')
        ->assertJsonPath('props.voices.data.0.id', $voice->id);
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Bài Giảng JSON DataTable',
        'slug' => 'bai-giang-json-datatable',
        'type' => 'audio',
        'media_url' => 'https://example.com/audio/sample.mp3',
        'duration' => 1800,
        'view_count' => 45,
        'is_featured' => false,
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
        'id',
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
        'category_id',
        'detail_url',
        'category_url',
        'created_at_formatted',
        'updated_at_formatted',
    ]);
});

test('create page renders successfully', function () {
    $response = $this->get(route('admin.dharma-voice.create'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice/create')
            ->has('categories')
            ->has('monastics')
            ->has('mediaTypes')
            ->has('statuses')
            ->has('urls.index')
            ->has('urls.store')
        );
});

test('store action creates a new dharma voice with slug and activity log', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Giáo Lý Bát Chánh Đạo',
        'slug' => '',
        'description' => 'Tóm lược con đường tám nhánh đưa đến giải thoát',
        'content' => '<p>Chi tiết bài thuyết giảng Bát Chánh Đạo</p>',
        'type' => 'video',
        'media_url' => 'https://www.youtube.com/watch?v=bat-chanh-dao',
        'duration' => 2400,
        'is_featured' => true,
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Giáo Lý Bát Chánh Đạo')->first();

    expect($voice)->not->toBeNull();
    expect($voice->id)->not->toBeNull();
    expect(Str::isUuid($voice->id))->toBeFalse();
    expect($voice->slug)->toBe('giao-ly-bat-chanh-dao');
    expect($voice->duration)->toBe(2400);
    expect((bool) $voice->is_featured)->toBeTrue();

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.created'));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action handles thumbnail and media file uploads', function () {
    Storage::fake('public');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Pháp Thoại Tải Tệp MP3',
        'type' => 'audio',
        'media_file' => UploadedFile::fake()->create('phap-thoai.mp3', 512, 'audio/mpeg'),
        'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 400, 300),
        'status' => 'published',
    ];

    $response = $this->post(route('admin.dharma-voice.store'), $payload);

    $voice = DharmaVoice::where('title', 'Pháp Thoại Tải Tệp MP3')->first();

    expect($voice)->not->toBeNull();
    expect($voice->media_url)->toStartWith('storage/dharma-voices/media/');
    expect($voice->thumbnail)->toStartWith('storage/dharma-voices/');

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->id));
});

test('store action supports both account monastic and guest monastic name', function () {
    $monastic = Monastic::factory()->create([
        'dharma_name' => 'Thích Minh Tuệ',
        'full_name' => 'Nguyễn Văn An',
    ]);

    $this->post(route('admin.dharma-voice.store'), [
        'category_id' => $this->category->id,
        'has_account' => true,
        'monastic_id' => $monastic->id,
        'title' => 'Bài Giảng Có Tài Khoản Giảng Sư',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=monastic1',
        'status' => 'published',
    ]);

    $voice1 = DharmaVoice::where('title', 'Bài Giảng Có Tài Khoản Giảng Sư')->first();
    expect($voice1?->monastic_id)->toBe($monastic->id);

    $this->post(route('admin.dharma-voice.store'), [
        'category_id' => $this->category->id,
        'has_account' => false,
        'monastic_name' => 'Thượng Tọa Thích Chân Tính (Khách mời)',
        'title' => 'Bài Giảng Giảng Sư Khách Mời',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=guest1',
        'status' => 'published',
    ]);

    $voice2 = DharmaVoice::where('title', 'Bài Giảng Giảng Sư Khách Mời')->first();
    expect($voice2?->monastic_id)->toBeNull();
    expect($voice2?->monastic_name)->toBe('Thượng Tọa Thích Chân Tính (Khách mời)');
});

test('detail page renders successfully', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Chi Tiết Bài Pháp Âm',
        'slug' => 'chi-tiet-bai-phap-am',
        'type' => 'text',
        'content' => '<p>Nội dung chi tiết</p>',
        'status' => 'draft',
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.dharma-voice.detail', $voice->id));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice/show')
            ->where('item.id', $voice->id)
            ->where('item.title', 'Chi Tiết Bài Pháp Âm')
            ->where('item.creator_name', $this->user->username)
            ->has('urls.index')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );
});

test('update action detects unchanged data and returns info message', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Pháp Âm Không Đổi',
        'slug' => 'phap-am-khong-doi',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=same',
        'status' => 'published',
        'is_featured' => false,
        'version' => 1,
    ]);

    $response = $this->put(route('admin.dharma-voice.update', $voice->id), [
        'category_id' => $this->category->id,
        'title' => 'Pháp Âm Không Đổi',
        'slug' => 'phap-am-khong-doi',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=same',
        'status' => 'published',
        'is_featured' => false,
        'version' => 1,
    ]);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action modifies dharma voice, increments version, and logs activity', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Ban Đầu',
        'slug' => 'tieu-de-ban-dau',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=init',
        'status' => 'draft',
        'version' => 1,
    ]);

    $response = $this->put(route('admin.dharma-voice.update', $voice->id), [
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Đã Cập Nhật',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=updated',
        'status' => 'published',
        'is_featured' => true,
        'version' => 1,
    ]);

    $voice->refresh();

    expect($voice->title)->toBe('Tiêu Đề Đã Cập Nhật');
    expect($voice->status)->toBe('published');
    expect($voice->version)->toBe(2);

    $response->assertRedirect(route('admin.dharma-voice.detail', $voice->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));

    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Concurrency Voice',
        'slug' => 'concurrency-voice',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=c1',
        'status' => 'published',
        'version' => 2,
    ]);

    $response = $this->put(route('admin.dharma-voice.update', $voice->id), [
        'category_id' => $this->category->id,
        'title' => 'Updated Stale',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=c2',
        'status' => 'published',
        'version' => 1,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));
});

test('confirm delete and destroy soft delete dharma voice and record activity log', function () {
    $voice = DharmaVoice::create([
        'category_id' => $this->category->id,
        'title' => 'Pháp Âm Cần Xóa',
        'slug' => 'phap-am-can-xoa',
        'type' => 'audio',
        'media_url' => 'https://example.com/del.mp3',
        'status' => 'published',
        'version' => 1,
    ]);

    $this->get(route('admin.dharma-voice.confirmDelete', $voice->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice/delete')
            ->where('item.id', $voice->id)
            ->has('urls.index')
            ->has('urls.delete')
        );

    $response = $this->delete(route('admin.dharma-voice.delete', $voice->id));

    $voice->refresh();
    expect($voice->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.dharma-voice.index'));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.deleted'));

    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', DharmaVoice::class)
        ->where('record_id', $voice->id)
        ->exists();

    expect($logExists)->toBeTrue();
});
