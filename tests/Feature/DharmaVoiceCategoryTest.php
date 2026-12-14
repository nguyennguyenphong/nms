<?php

use App\Modules\Common\Presentation\Http\Middleware\HandleInertiaRequests;
use App\Models\ActivityLog;
use App\Models\DharmaVoice;
use App\Models\DharmaVoiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists dharma voice categories successfully', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'kinh-trung-bo',
        'dharma_category_name' => 'Kinh Trung Bộ',
        'description' => 'Các bài giảng về kinh điển Nikaya',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.index'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice-category/index')
            ->where('categories.data.0.dharma_category_name', 'Kinh Trung Bộ')
            ->where('categories.data.0.id', $category->id)
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('index returns an Inertia response for XMLHttpRequest visits', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'ajax-inertia-category',
        'dharma_category_name' => 'AJAX Inertia Category',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $inertiaVersion = app(HandleInertiaRequests::class)->version(request()) ?? '';

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $inertiaVersion,
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'text/html, application/xhtml+xml',
    ])->get(route('admin.dharma-voice-category.index'));

    $response->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'admin/dharma-voice-category/index')
        ->assertJsonPath('props.categories.data.0.id', $category->id);
});

test('index returns json datatable response when requested via ajax or query parameter', function () {
    DharmaVoiceCategory::create([
        'slug' => 'kinh-tang-chi',
        'dharma_category_name' => 'Kinh Tăng Chi',
        'is_active' => true,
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
        'id',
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

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice-category/create')
            ->has('urls.index')
            ->has('urls.store')
        );
});

test('store action creates a new dharma voice category and records activity log', function () {
    $payload = [
        'dharma_category_name' => 'Kinh Pháp Cú Giảng Giải',
        'display_order' => 3,
        'is_active' => true,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Kinh Pháp Cú Giảng Giải')->first();

    expect($category)->not->toBeNull();
    expect($category->id)->not->toBeNull();
    expect(Str::isUuid($category->id))->toBeFalse();
    expect($category->display_order)->toBe(3);
    expect((bool) $category->is_active)->toBeTrue();

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.created'));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.dharma-voice-category.store'), [
        'dharma_category_name' => '',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors(['dharma_category_name']);
});

test('store action auto-generates slug when left empty', function () {
    $payload = [
        'dharma_category_name' => 'Thiền Nguyên Thủy Vipassana',
        'slug' => '',
        'is_active' => true,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Thiền Nguyên Thủy Vipassana')->first();

    expect($category)->not->toBeNull();
    expect($category->slug)->toBe('thien-nguyen-thuy-vipassana');
    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->id));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action auto-increments display order when not provided', function () {
    DharmaVoiceCategory::create([
        'slug' => 'danh-muc-1',
        'dharma_category_name' => 'Danh Mục 1',
        'display_order' => 10,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Danh Mục 2 Tự Tăng Thứ Tự',
        'display_order' => null,
        'is_active' => true,
    ];

    $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Danh Mục 2 Tự Tăng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(11);
});

test('store action allows duplicate display order', function () {
    DharmaVoiceCategory::create([
        'slug' => 'danh-muc-a',
        'dharma_category_name' => 'Danh Mục A',
        'display_order' => 5,
        'is_active' => true,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Danh Mục B Cùng Thứ Tự',
        'display_order' => 5,
        'is_active' => true,
    ];

    $response = $this->post(route('admin.dharma-voice-category.store'), $payload);

    $category = DharmaVoiceCategory::where('dharma_category_name', 'Danh Mục B Cùng Thứ Tự')->first();

    expect($category)->not->toBeNull();
    expect($category->display_order)->toBe(5);
    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->id));
});

test('detail page renders successfully for existing dharma voice category', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'khoa-niem-phat',
        'dharma_category_name' => 'Khóa Niệm Phật',
        'is_active' => true,
        'display_order' => 4,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.detail', $category->id));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice-category/show')
            ->where('item.id', $category->id)
            ->where('item.dharma_category_name', 'Khóa Niệm Phật')
            ->where('item.creator_name', $this->user->username)
            ->has('urls.index')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );
});

test('update action detects unchanged data and returns info message', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'thien-quan-tam',
        'dharma_category_name' => 'Thiền Quán Tâm',
        'is_active' => true,
        'display_order' => 5,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Thiền Quán Tâm',
        'display_order' => 5,
        'is_active' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->id), $payload);

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action modifies dharma voice category and increments version', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'khoa-tu-hoc-phat',
        'dharma_category_name' => 'Khóa Tu Học Phật',
        'is_active' => true,
        'display_order' => 6,
        'version' => 1,
    ]);

    $payload = [
        'dharma_category_name' => 'Khóa Tu Học Phật Căn Bản',
        'display_order' => 6,
        'is_active' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->id), $payload);

    $category->refresh();

    expect($category->dharma_category_name)->toBe('Khóa Tu Học Phật Căn Bản');
    expect($category->version)->toBe(2);

    $response->assertRedirect(route('admin.dharma-voice-category.detail', $category->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));

    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'concurrency-category',
        'dharma_category_name' => 'Concurrency Category',
        'is_active' => true,
        'display_order' => 7,
        'version' => 2,
    ]);

    $payload = [
        'dharma_category_name' => 'Tên Mới Gây Xung Đột',
        'display_order' => 7,
        'is_active' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.dharma-voice-category.update', $category->id), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));
});

test('confirm delete page renders preview of child dharma voices', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'category-with-voices',
        'dharma_category_name' => 'Danh Mục Có Bài Giảng',
        'is_active' => true,
        'display_order' => 8,
        'version' => 1,
    ]);

    DharmaVoice::create([
        'category_id' => $category->id,
        'title' => 'Bài Giảng Thuộc Danh Mục',
        'slug' => 'bai-giang-thuoc-danh-muc',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sample123',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.dharma-voice-category.confirmDelete', $category->id));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/dharma-voice-category/delete')
            ->where('item.id', $category->id)
            ->where('item.dharma_category_name', 'Danh Mục Có Bài Giảng')
            ->where('voices.0.title', 'Bài Giảng Thuộc Danh Mục')
            ->has('urls.index')
            ->has('urls.delete')
        );
});

test('delete action soft deletes category and cascades to child voices', function () {
    $category = DharmaVoiceCategory::create([
        'slug' => 'category-to-delete',
        'dharma_category_name' => 'Danh Mục Cần Xóa',
        'is_active' => true,
        'display_order' => 9,
        'version' => 1,
    ]);

    $voice = DharmaVoice::create([
        'category_id' => $category->id,
        'title' => 'Bài Giảng Sẽ Bị Xóa Mềm Kèm Theo',
        'slug' => 'bai-giang-se-bi-xoa-kem',
        'type' => 'video',
        'media_url' => 'https://youtube.com/watch?v=sample456',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.dharma-voice-category.delete', $category->id));

    $category->refresh();
    $voice->refresh();

    expect($category->deleted_at)->not->toBeNull();
    expect($voice->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.dharma-voice-category.index'));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.deleted'));

    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', DharmaVoiceCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});
