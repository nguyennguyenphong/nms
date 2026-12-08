<?php

use App\Models\ContentSetting;
use App\Models\TempleNews;
use App\Models\TempleNewsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleNewsCategory::create([
        'slug' => 'tin-tuc-phat-su',
        'news_category_name' => 'Tin Tức Phật Sự',
        'description' => 'Chuyên mục tin tức',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists news successfully', function () {
    TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Đại Lễ Vu Lan Báo Hiếu PL.2568',
        'slug' => 'dai-le-vu-lan-bao-hieu-pl2568',
        'summary' => 'Tóm tắt đại lễ Vu Lan Báo Hiếu',
        'content' => '<p>Chương trình chi tiết đại lễ Vu Lan</p>',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news.index'));

    $response->assertStatus(200);
    $response->assertSee('Đại Lễ Vu Lan Báo Hiếu PL.2568');
})->group('legacy-blade');

test('index datatable returns structured json response when requested via ajax or query format=json', function () {
    TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Tin Tức Phật Sự Mới Nhất',
        'slug' => 'tin-tuc-phat-su-moi-nhat',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung bài viết</p>',
        'status' => 'published',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news.index', ['format' => 'json']));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data',
        'meta' => [
            'total',
            'per_page',
            'current_page',
        ],
    ]);
});

test('create page renders successfully without showing audit storage information', function () {
    $response = $this->get(route('admin.temple-news.create'));

    $response->assertStatus(200);
    $response->assertSee('Đăng bài viết tin tức mới');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
})->group('legacy-blade');

test('store action creates a new news article with a database ID and version 1', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Khóa Tu Mùa Hè Dành Cho Tuổi Trẻ',
        'summary' => 'Thông báo khóa tu mùa hè',
        'content' => '<p>Chương trình sinh hoạt tu học hè</p>',
        'status' => 'published',
        'priority_level' => 1,
        'content_setting' => [
            'sort_order' => 10,
            'is_public' => true,
            'is_featured' => true,
            'allow_comment' => true,
            'allow_share' => true,
            'meta_title' => 'Khóa Tu Mùa Hè',
            'meta_description' => 'Khóa tu mùa hè cho bạn trẻ',
            'meta_keywords' => 'khoa tu, mua he, chua long khanh',
        ],
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $news = TempleNews::where('title', 'Khóa Tu Mùa Hè Dành Cho Tuổi Trẻ')->first();

    expect($news)->not->toBeNull();
    expect($news->id)->not->toBeNull();
    expect($news->slug)->toBe('khoa-tu-mua-he-danh-cho-tuoi-tre');
    expect($news->version)->toBe(1);

    $setting = ContentSetting::where('content_type', TempleNews::class)
        ->where('content_id', $news->id)
        ->first();
    expect($setting)->not->toBeNull();
    expect((bool) $setting->is_featured)->toBeTrue();
    expect($setting->meta_title)->toBe('Khóa Tu Mùa Hè');

    $response->assertRedirect(route('admin.temple-news.detail', $news->id));
});

test('store action respects a custom user slug', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Phật Giáo Và Đời Sống Tâm Linh',
        'slug' => 'custom-phat-giao-doi-song',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung chi tiết</p>',
        'status' => 'draft',
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $news = TempleNews::where('title', 'Phật Giáo Và Đời Sống Tâm Linh')->first();
    expect($news)->not->toBeNull();
    expect($news->id)->toBeGreaterThan(0);
    expect($news->slug)->toBe('custom-phat-giao-doi-song');
    $response->assertRedirect(route('admin.temple-news.detail', $news->id));
});

test('store action validates required fields', function () {
    $response = $this->post(route('admin.temple-news.store'), []);

    $response->assertSessionHasErrors([
        'category_id',
        'title',
        'summary',
        'content',
        'status',
    ]);
});

test('store action handles thumbnail and banner upload successfully', function () {
    Storage::fake('public');

    $thumbnail = UploadedFile::fake()->image('thumb.jpg', 600, 400);
    $banner = UploadedFile::fake()->image('banner.png', 1200, 500);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Hình Ảnh Phật Đản Tuyệt Đẹp',
        'summary' => 'Bộ sưu tập hình ảnh',
        'content' => '<p>Chi tiết hình ảnh</p>',
        'status' => 'published',
        'thumbnail' => $thumbnail,
        'banner' => $banner,
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $news = TempleNews::where('title', 'Hình Ảnh Phật Đản Tuyệt Đẹp')->first();
    expect($news)->not->toBeNull();
    expect($news->thumbnail)->not->toBeNull();
    $expectedDatePrefix = 'storage/'.now()->format('Y/m/d').'/';
    expect($news->thumbnail)->toStartWith($expectedDatePrefix);
    expect($news->banner)->not->toBeNull();
    expect($news->banner)->toStartWith($expectedDatePrefix);

    $cleanThumbPath = str_replace('storage/', '', $news->thumbnail);
    $cleanBannerPath = str_replace('storage/', '', $news->banner);

    Storage::disk('public')->assertExists($cleanThumbPath);
    Storage::disk('public')->assertExists($cleanBannerPath);
});

test('ckeditor upload for temple-news uses unified temple-news directory with year month subfolder', function () {
    Storage::fake('public');

    $editorImage = UploadedFile::fake()->image('content-img.jpg', 800, 600);

    $response = $this->post(route('admin.temple-media.upload-editor'), [
        'upload' => $editorImage,
        'model_name' => 'App\Models\TempleNews',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'uploaded' => 1,
    ]);

    $data = $response->json();
    $expectedSubdir = 'temple-news/'.date('Y/m');
    expect($data['url'])->toContain($expectedSubdir);
});

test('detail page renders successfully for existing news article with audit', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Ý Nghĩa Ngày Rằm Tháng Giêng',
        'slug' => 'y-nghia-ngay-ram-thang-gieng',
        'summary' => 'Tóm tắt bài viết ý nghĩa',
        'content' => '<p>Chi tiết bài viết ý nghĩa</p>',
        'status' => 'published',
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->get(route('admin.temple-news.detail', $news->id));

    $response->assertStatus(200);
    $response->assertSee('Ý Nghĩa Ngày Rằm Tháng Giêng');
    $response->assertSee('Thông tin lưu trữ hệ thống');
})->group('legacy-blade');

test('update action detects unchanged data and returns info toast', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Chưa Sửa Đổi',
        'slug' => 'bai-viet-chua-sua-doi',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung bài viết</p>',
        'status' => 'published',
        'priority_level' => 1,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Chưa Sửa Đổi',
        'slug' => 'bai-viet-chua-sua-doi',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung bài viết</p>',
        'status' => 'published',
        'priority_level' => 1,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news.update', $news->id), $payload);

    $response->assertRedirect(route('admin.temple-news.detail', $news->id));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action updates news article, regenerates slug on title change, and increments version', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Tiêu Đề Cũ Của Tin Tức',
        'slug' => 'tieu-de-cu-cua-tin-tuc',
        'summary' => 'Tóm tắt cũ',
        'content' => '<p>Nội dung cũ</p>',
        'status' => 'draft',
        'version' => 1,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Tiêu Đề Mới Hoàn Toàn',
        'summary' => 'Tóm tắt mới',
        'content' => '<p>Nội dung mới</p>',
        'status' => 'published',
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news.update', $news->id), $payload);

    $news->refresh();
    expect($news->title)->toBe('Tiêu Đề Mới Hoàn Toàn');
    expect($news->slug)->toBe('tieu-de-moi-hoan-toan');
    expect($news->version)->toBe(2);

    $response->assertRedirect(route('admin.temple-news.detail', $news->id));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));
});

test('update action fails with optimistic locking error when version is stale', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Kiểm Tra Phiên Bản Concurrency',
        'slug' => 'kiem-tra-phien-ban-concurrency',
        'summary' => 'Tóm tắt',
        'content' => '<p>Nội dung</p>',
        'status' => 'draft',
        'version' => 2,
    ]);

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Thay Đổi Nội Dung',
        'summary' => 'Tóm tắt sửa',
        'content' => '<p>Nội dung sửa</p>',
        'status' => 'published',
        'version' => 1, // Stale version!
    ];

    $response = $this->put(route('admin.temple-news.update', $news->id), $payload);

    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));
});

test('update action handles replacing and removing thumbnail and banner', function () {
    Storage::fake('public');

    $oldThumb = UploadedFile::fake()->image('old-thumb.jpg');
    $oldPath = $oldThumb->store('temple-news', 'public');

    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Có Ảnh',
        'slug' => 'bai-viet-co-anh',
        'summary' => 'Tóm tắt',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'thumbnail' => 'storage/'.$oldPath,
        'version' => 1,
    ]);

    Storage::disk('public')->assertExists($oldPath);

    // Request removing thumbnail
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Có Ảnh',
        'slug' => 'bai-viet-co-anh',
        'summary' => 'Tóm tắt',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'remove_thumbnail' => true,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news.update', $news->id), $payload);

    $news->refresh();
    expect($news->thumbnail)->toBeNull();
    Storage::disk('public')->assertMissing($oldPath);
});

test('update action compares with existing image and keeps same image without duplicating', function () {
    Storage::fake('public');

    $thumb = UploadedFile::fake()->image('same-thumb.jpg', 400, 300);
    $savedPath = $thumb->store('temple-news/thumbnail', 'public');

    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Trùng Ảnh',
        'slug' => 'bai-viet-trung-anh',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'thumbnail' => 'storage/'.$savedPath,
        'version' => 1,
    ]);

    // Send the exact same file in update
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Trùng Ảnh Đã Sửa Title',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'thumbnail' => $thumb,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-news.update', $news->id), $payload);

    $news->refresh();
    expect($news->thumbnail)->toBe('storage/'.$savedPath);
    expect($news->version)->toBe(2);
});

test('update action uploads new thumbnail and banner into dedicated subfolders', function () {
    Storage::fake('public');

    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Cần Đổi Ảnh',
        'slug' => 'bai-viet-can-doi-anh',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'version' => 1,
    ]);

    $newThumb = UploadedFile::fake()->image('new-thumb.jpg', 500, 300);
    $newBanner = UploadedFile::fake()->image('new-banner.jpg', 1000, 400);

    $response = $this->put(route('admin.temple-news.update', $news->id), [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Cần Đổi Ảnh',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'thumbnail' => $newThumb,
        'banner' => $newBanner,
        'version' => 1,
    ]);

    $news->refresh();
    $expectedDatePrefix = 'storage/'.now()->format('Y/m/d').'/';
    expect($news->thumbnail)->toStartWith($expectedDatePrefix);
    expect($news->banner)->toStartWith($expectedDatePrefix);
});

test('confirmDelete page renders delete confirmation view with DELETE PERMANENT', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Chuẩn Bị Xóa',
        'slug' => 'bai-viet-chuan-bi-xoa',
        'summary' => 'Tóm tắt',
        'content' => '<p>Nội dung</p>',
        'status' => 'draft',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news.confirmDelete', $news->id));

    $response->assertStatus(200);
    $response->assertSee('DELETE PERMANENT');
    $response->assertSee('Bài Viết Chuẩn Bị Xóa');
})->group('legacy-blade');

test('destroy action soft deletes the news article successfully', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Cần Xóa Ngay',
        'slug' => 'bai-viet-can-xoa-ngay',
        'summary' => 'Tóm tắt',
        'content' => '<p>Nội dung</p>',
        'status' => 'draft',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-news.delete', $news->id));

    $response->assertRedirect(route('admin.temple-news.index'));
    expect(TempleNews::find($news->id))->toBeNull();
    expect(TempleNews::withTrashed()->find($news->id))->not->toBeNull();
});

test('category select in news form excludes hidden categories', function () {
    TempleNewsCategory::create([
        'slug' => 'danh-muc-an',
        'news_category_name' => 'Danh Mục Đã Ẩn',
        'is_active' => false,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-news.create'));

    $response->assertStatus(200);
    $response->assertSee('Tin Tức Phật Sự');
    $response->assertDontSee('Danh Mục Đã Ẩn');
})->group('legacy-blade');

test('store action validates video_url must be a valid url', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Có Đường Dẫn Video',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung bài viết</p>',
        'status' => 'draft',
        'video_url' => 'not-a-valid-url-format',
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $response->assertSessionHasErrors(['video_url']);
    $response->assertSessionHas('type', 'error');
});

test('store action accepts valid video_url', function () {
    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Video Hợp Lệ',
        'summary' => 'Tóm tắt bài viết video',
        'content' => '<p>Nội dung bài viết video</p>',
        'status' => 'draft',
        'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $response->assertSessionDoesntHaveErrors();
    $news = TempleNews::where('title', 'Bài Viết Video Hợp Lệ')->first();
    expect($news)->not->toBeNull();
    expect($news->video_url)->toBe('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
});

test('store action validates published_at cannot be earlier than today', function () {
    $pastDate = now()->subDay()->format('d-m-Y H:i:s');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Xuất Bản Trong Quá Khứ',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung bài viết</p>',
        'status' => 'published',
        'published_at' => $pastDate,
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $response->assertSessionHasErrors(['published_at']);
    $response->assertSessionHas('type', 'error');
});

test('store action accepts valid future published_at date', function () {
    $futureDate = now()->addDays(2)->format('d-m-Y H:i:s');

    $payload = [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Lên Lịch Tương Lai',
        'summary' => 'Tóm tắt bài viết lên lịch',
        'content' => '<p>Nội dung bài viết lên lịch</p>',
        'status' => 'published',
        'published_at' => $futureDate,
    ];

    $response = $this->post(route('admin.temple-news.store'), $payload);

    $response->assertSessionDoesntHaveErrors();
    $news = TempleNews::where('title', 'Bài Viết Lên Lịch Tương Lai')->first();
    expect($news)->not->toBeNull();
    expect($news->published_at)->not->toBeNull();
});

test('update action validates video_url and published_at changes', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Tin Tức Đã Đăng Trước Đây',
        'slug' => 'tin-tuc-da-dang-truoc-day',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'published_at' => now()->subDays(5),
        'version' => 1,
    ]);

    // Test invalid video_url update
    $response = $this->put(route('admin.temple-news.update', $news->id), [
        'category_id' => $this->category->id,
        'title' => 'Tin Tức Đã Đăng Trước Đây',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'video_url' => 'invalid-link',
        'version' => 1,
    ]);

    $response->assertSessionHasErrors(['video_url']);

    // Test modifying published_at to another past date
    $responsePast = $this->put(route('admin.temple-news.update', $news->id), [
        'category_id' => $this->category->id,
        'title' => 'Tin Tức Đã Đăng Trước Đây',
        'summary' => 'Tóm tắt bài viết',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'published_at' => now()->subDay()->format('d-m-Y H:i:s'),
        'version' => 1,
    ]);

    $responsePast->assertSessionHasErrors(['published_at']);

    // Test keeping existing published_at date succeeds
    $responseKeep = $this->put(route('admin.temple-news.update', $news->id), [
        'category_id' => $this->category->id,
        'title' => 'Tin Tức Đã Đăng Cập Nhật Tiêu Đề',
        'summary' => 'Tóm tắt bài viết mới',
        'content' => '<p>Nội dung</p>',
        'status' => 'published',
        'published_at' => $news->published_at->format('d-m-Y H:i:s'),
        'version' => 1,
    ]);

    $responseKeep->assertSessionDoesntHaveErrors();
    $news->refresh();
    expect($news->title)->toBe('Tin Tức Đã Đăng Cập Nhật Tiêu Đề');
});

test('store action successfully generates unique slug when article with same title was soft deleted', function () {
    // 1. Create original news article
    $originalNews = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Đại Lễ Phật Đản Toàn Quốc',
        'slug' => 'dai-le-phat-dan-toan-quoc',
        'summary' => 'Tóm tắt bài viết gốc',
        'content' => '<p>Nội dung gốc</p>',
        'status' => 'published',
        'version' => 1,
    ]);

    // 2. Soft delete the original news article
    $originalNews->delete();
    expect(TempleNews::find($originalNews->id))->toBeNull();
    expect(TempleNews::withTrashed()->find($originalNews->id))->not->toBeNull();

    // 3. Create a new news article with the exact same title
    $response = $this->post(route('admin.temple-news.store'), [
        'category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản Toàn Quốc',
        'summary' => 'Tóm tắt bài viết mới sau khi xóa bài cũ',
        'content' => '<p>Nội dung bài viết mới</p>',
        'status' => 'published',
    ]);

    $response->assertSessionDoesntHaveErrors();

    $newNews = TempleNews::where('title', 'Đại Lễ Phật Đản Toàn Quốc')->whereNull('deleted_at')->first();
    expect($newNews)->not->toBeNull();
    expect($newNews->id)->not->toBe($originalNews->id);
    // Unique slug should append -1 to avoid duplicate key conflict with deleted row
    expect($newNews->slug)->toBe('dai-le-phat-dan-toan-quoc-1');
});

test('store action automatically makes custom slug unique if duplicate with active or deleted article', function () {
    TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Bài Viết Thứ Nhất',
        'slug' => 'slug-tuy-chinh-trung-lap',
        'summary' => 'Tóm tắt 1',
        'content' => '<p>Nội dung 1</p>',
        'status' => 'draft',
        'version' => 1,
    ]);

    // Attempt to store another article with the exact same custom slug
    $response = $this->post(route('admin.temple-news.store'), [
        'category_id' => $this->category->id,
        'title' => 'Bài Viết Thứ Hai Cùng Slug',
        'slug' => 'slug-tuy-chinh-trung-lap',
        'summary' => 'Tóm tắt 2',
        'content' => '<p>Nội dung 2</p>',
        'status' => 'draft',
    ]);

    $response->assertSessionDoesntHaveErrors();

    $secondNews = TempleNews::where('title', 'Bài Viết Thứ Hai Cùng Slug')->first();
    expect($secondNews)->not->toBeNull();
    expect($secondNews->slug)->toBe('slug-tuy-chinh-trung-lap-1');
});

test('inertia pages render expected components and props for temple news', function () {
    $news = TempleNews::create([
        'category_id' => $this->category->id,
        'author_id' => $this->user->id,
        'title' => 'Tin Tức Inertia Test',
        'slug' => 'tin-tuc-inertia-test',
        'summary' => 'Tóm tắt test Inertia',
        'content' => '<p>Nội dung test Inertia</p>',
        'status' => 'published',
        'priority_level' => 1,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-news.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news/index')
            ->has('news.data')
            ->has('totalNews')
            ->has('totalActive')
            ->has('totalHidden')
            ->has('totalDeletedData')
            ->has('filters')
            ->has('urls.index')
            ->has('urls.create')
        );

    $this->get(route('admin.temple-news.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news/create')
            ->has('categories')
            ->has('newsStatuses')
            ->has('newsPriorities')
            ->has('urls.index')
            ->has('urls.store')
        );

    $this->get(route('admin.temple-news.detail', $news->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news/show')
            ->where('item.id', $news->id)
            ->where('item.title', 'Tin Tức Inertia Test')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );

    $this->get(route('admin.temple-news.confirmDelete', $news->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-news/delete')
            ->where('item.id', $news->id)
            ->has('urls.delete')
        );
});

test('published news defaults published_at to now when omitted and schedules future articles out of live scope', function () {
    $immediateResponse = $this->post(route('admin.temple-news.store'), [
        'category_id' => $this->category->id,
        'title' => 'Tin Xuất Bản Ngay',
        'summary' => 'Tóm tắt xuất bản ngay',
        'content' => '<p>Nội dung xuất bản ngay</p>',
        'status' => 'published',
    ]);
    $immediateResponse->assertSessionDoesntHaveErrors();

    $immediateNews = TempleNews::where('title', 'Tin Xuất Bản Ngay')->first();
    expect($immediateNews)->not->toBeNull();
    expect($immediateNews->published_at)->not->toBeNull();

    $futureResponse = $this->post(route('admin.temple-news.store'), [
        'category_id' => $this->category->id,
        'title' => 'Tin Hẹn Giờ Tương Lai',
        'summary' => 'Tóm tắt hẹn giờ',
        'content' => '<p>Nội dung hẹn giờ</p>',
        'status' => 'published',
        'published_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
    ]);
    $futureResponse->assertSessionDoesntHaveErrors();

    $futureNews = TempleNews::where('title', 'Tin Hẹn Giờ Tương Lai')->first();
    expect($futureNews)->not->toBeNull();

    $liveIds = TempleNews::query()->isLive()->pluck('id')->all();
    expect($liveIds)->toContain($immediateNews->id);
    expect($liveIds)->not->toContain($futureNews->id);
});
