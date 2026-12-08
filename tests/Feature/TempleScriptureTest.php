<?php

use App\Models\ActivityLog;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleScriptureCategory::create([
        'slug' => 'kinh-tang-nikaya',
        'scripture_category_name' => 'Kinh Tạng Nikaya',
        'description' => 'Mô tả bộ kinh tạng Nikaya',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page renders inertia component with stats and clickable category url', function () {
    TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Trường Bộ (Digha Nikaya)',
        'slug' => 'kinh-truong-bo-digha-nikaya',
        'author' => 'Đức Phật Thích Ca',
        'translator' => 'HT. Thích Minh Châu',
        'summary' => 'Tóm tắt tập kinh Trường Bộ gồm 34 bài kinh dài',
        'content' => '<p>Chi tiết nội dung kinh Trường Bộ</p>',
        'is_featured' => true,
        'is_public' => true,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture/index')
            ->has('scriptures.data', 1)
            ->where('scriptures.data.0.title', 'Kinh Trường Bộ (Digha Nikaya)')
            ->where('scriptures.data.0.category_url', route('admin.temple-scripture-category.detail', $this->category->id))
            ->where('stats.total', 1)
            ->where('stats.active', 1)
            ->where('stats.hidden', 0)
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('index returns json datatable response when requested via ajax or query format=json', function () {
    TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Trung Bộ',
        'slug' => 'kinh-trung-bo',
        'summary' => 'Tóm tắt kinh Trung Bộ',
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.temple-scripture.index', ['format' => 'json']));

    $response->assertOk();
    $response->assertJsonStructure([
        'data',
        'recordsTotal',
        'recordsFiltered',
        'meta',
    ]);
});

test('create page renders inertia form with only active categories', function () {
    TempleScriptureCategory::create([
        'slug' => 'danh-muc-an',
        'scripture_category_name' => 'Danh Mục Kinh Sách Bị Ẩn',
        'is_active' => false,
        'display_order' => 99,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture/create')
            ->has('categories', 1)
            ->where('categories.0.id', $this->category->id)
            ->where('categories.0.scripture_category_name', 'Kinh Tạng Nikaya')
            ->where('categories.0.level', 1)
            ->has('urls.index')
            ->has('urls.store')
        );
});

test('store action creates a new scripture with a database ID and version 1 and records audit observer', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Tương Ưng Bộ (Samyutta Nikaya)',
        'author' => 'Đức Phật',
        'translator' => 'HT. Thích Minh Châu',
        'summary' => 'Bộ kinh Tương Ưng tập hợp các bài kinh liên kết theo chủ đề',
        'content' => '<p>Nội dung chi tiết kinh Tương Ưng</p>',
        'is_featured' => true,
        'is_public' => true,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Tương Ưng Bộ (Samyutta Nikaya)')->first();

    expect($scripture)->not->toBeNull();
    expect(Str::isUuid($scripture->id))->toBeFalse();
    expect($scripture->slug)->toBe('kinh-tuong-ung-bo-samyutta-nikaya');
    expect($scripture->version)->toBe(1);
    expect($scripture->category_id)->toBe($this->category->id);

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.created'));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action rejects hidden category', function () {
    $hiddenCategory = TempleScriptureCategory::create([
        'slug' => 'danh-muc-bi-an',
        'scripture_category_name' => 'Danh Mục Bị Ẩn',
        'is_active' => false,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response = $this->post(route('admin.temple-scripture.store'), [
        'category_id' => $hiddenCategory->id,
        'title' => 'Kinh Trong Danh Mục Ẩn',
        'summary' => 'Tóm tắt',
        'is_featured' => false,
        'is_public' => true,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    expect(TempleScripture::where('title', 'Kinh Trong Danh Mục Ẩn')->exists())->toBeFalse();
});

test('store action uses custom slug when provided by user', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Tăng Chi Bộ',
        'slug' => 'kinh-tang-chi-tuy-chinh-2026',
        'summary' => 'Tóm tắt kinh Tăng Chi',
        'is_featured' => false,
        'is_public' => true,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Tăng Chi Bộ')->first();

    expect($scripture)->not->toBeNull();
    expect($scripture->slug)->toBe('kinh-tang-chi-tuy-chinh-2026');
    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->id));
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-scripture.store'), [
        'title' => '',
        'category_id' => '',
        'summary' => '',
        'is_featured' => true,
        'is_public' => true,
    ]);

    $response->assertSessionHasErrors(['title', 'category_id', 'summary']);
});

test('store action enforces minimum 5 characters on title and summary', function () {
    $response = $this->post(route('admin.temple-scripture.store'), [
        'title' => 'Abc',
        'category_id' => $this->category->id,
        'summary' => '1234',
        'is_featured' => false,
        'is_public' => true,
    ]);

    $response->assertSessionHasErrors(['title', 'summary']);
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
        'is_featured' => true,
        'is_public' => true,
    ];

    $response = $this->post(route('admin.temple-scripture.store'), $payload);

    $scripture = TempleScripture::where('title', 'Kinh Pháp Cú Bìa Đẹp')->first();

    expect($scripture)->not->toBeNull();
    expect($scripture->cover_image)->not->toBeNull();
    expect($scripture->pdf_url)->not->toBeNull();
    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->id));
});

test('detail page renders inertia view for existing scripture', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Bát Nhã Ba La Mật Đa',
        'slug' => 'kinh-bat-nha-ba-la-mat-da',
        'summary' => 'Tâm kinh Bát Nhã',
        'content' => '<p>Quán Tự Tại Bồ Tát hành thâm Bát nhã Ba la mật đa...</p>',
        'is_featured' => true,
        'is_public' => true,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture.detail', $scripture->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture/show')
            ->where('item.id', $scripture->id)
            ->where('item.title', 'Kinh Bát Nhã Ba La Mật Đa')
            ->has('categories')
            ->has('urls.index')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );
});

test('update action detects unchanged data and returns info flash', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Kim Cang Bát Nhã',
        'slug' => 'kinh-kim-cang-bat-nha',
        'author' => 'Đức Phật',
        'translator' => 'Cưu Ma La Thập',
        'summary' => 'Kinh Kim Cang',
        'content' => '<p>Như thị ngã văn...</p>',
        'is_featured' => false,
        'is_public' => true,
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
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->id), $payload);

    $scripture->refresh();
    expect($scripture->version)->toBe(1);

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action modifies scripture, regenerates slug on title change, and increments version', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Pháp Hoa Ban Đầu',
        'slug' => 'kinh-phap-hoa-ban-dau',
        'summary' => 'Tóm tắt kinh Pháp Hoa',
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Diệu Pháp Liên Hoa Đầy Đủ',
        'summary' => 'Tóm tắt kinh Diệu Pháp Liên Hoa cập nhật',
        'is_featured' => true,
        'is_public' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->id), $payload);

    $scripture->refresh();

    expect($scripture->title)->toBe('Kinh Diệu Pháp Liên Hoa Đầy Đủ');
    expect($scripture->slug)->toBe('kinh-dieu-phap-lien-hoa-day-du');
    expect($scripture->version)->toBe(2);
    expect((bool) $scripture->is_featured)->toBeTrue();

    $response->assertRedirect(route('admin.temple-scripture.detail', $scripture->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));

    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action prevents concurrent modifications when version is mismatched', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Lăng Nghiêm',
        'slug' => 'kinh-lang-nghiem',
        'summary' => 'Tóm tắt kinh Lăng Nghiêm',
        'is_featured' => false,
        'is_public' => true,
        'version' => 2,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Kinh Lăng Nghiêm Đổi Tên',
        'summary' => 'Tóm tắt',
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-scripture.update', $scripture->id), $payload);

    $scripture->refresh();
    expect($scripture->version)->toBe(2);
    expect($scripture->title)->toBe('Kinh Lăng Nghiêm');

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));
});

test('confirm delete page renders inertia delete confirmation', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Chuẩn Bị Xóa',
        'slug' => 'kinh-chuan-bi-xoa',
        'summary' => 'Tóm tắt',
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-scripture.confirmDelete', $scripture->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-scripture/delete')
            ->where('item.id', $scripture->id)
            ->where('item.title', 'Kinh Chuẩn Bị Xóa')
            ->has('urls.index')
            ->has('urls.delete')
        );
});

test('delete action soft deletes scripture and records audit observer', function () {
    $scripture = TempleScripture::create([
        'category_id' => $this->category->id,
        'title' => 'Kinh Sẽ Bị Xóa Mềm',
        'slug' => 'kinh-se-bi-xoa-mem',
        'summary' => 'Tóm tắt',
        'is_featured' => false,
        'is_public' => true,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-scripture.delete', $scripture->id));

    $scripture->refresh();
    expect($scripture->deleted_at)->not->toBeNull();

    $response->assertRedirect(route('admin.temple-scripture.index'));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.deleted'));

    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', TempleScripture::class)
        ->where('record_id', $scripture->id)
        ->exists();

    expect($logExists)->toBeTrue();
});
