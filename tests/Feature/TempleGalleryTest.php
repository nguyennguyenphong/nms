<?php

use App\Models\ActivityLog;
use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory;
use App\Models\TempleGalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleGalleryCategory::create([
        'code' => 'TGC-SEED-01',
        'gallery_category_name' => 'Lễ Hội Phật Giáo',
        'slug' => 'le-hoi-phat-giao',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('gallery index page lists galleries correctly', function () {
    TempleGallery::create([
        'code' => 'TGL-INDEX-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản PL.2570',
        'slug' => 'dai-le-phat-dan-pl2570',
        'status' => 'published',
        'is_featured' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.index'));

    $response->assertStatus(200);
    $response->assertSee('Đại Lễ Phật Đản PL.2570');
    $response->assertSee('TGL-INDEX-001');
});

test('gallery create page loads active categories', function () {
    $response = $this->get(route('admin.temple-gallery.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo bộ sưu tập hình ảnh');
    $response->assertSee('Lễ Hội Phật Giáo');
});

test('gallery store action creates gallery with unique slug and auto code', function () {
    $payload = [
        'gallery_category_id' => $this->category->id,
        'title' => 'Khóa Tu Một Ngày An Lạc',
        'description' => 'Mô tả tóm tắt bộ sưu tập',
        'event_date' => '2026-06-20',
        'location' => 'Chùa Long Khánh',
        'photographer' => 'Ban Truyền Thông',
        'status' => 'published',
        'is_featured' => 1,
        'display_order' => 2,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);

    $gallery = TempleGallery::where('title', 'Khóa Tu Một Ngày An Lạc')->first();

    expect($gallery)->not->toBeNull();
    expect($gallery->code)->not->toBeNull();
    expect(Str::isUuid($gallery->code))->toBeFalse();
    expect($gallery->slug)->toBe('khoa-tu-mot-ngay-an-lac');
    expect($gallery->location)->toBe('Chùa Long Khánh');
    expect($gallery->photographer)->toBe('Ban Truyền Thông');
    expect((int) $gallery->is_featured)->toBe(1);
    expect($gallery->status)->toBe('published');
    expect($gallery->version)->toBe(1);
    expect($gallery->created_by)->toBe($this->user->id);
    expect($gallery->updated_by)->toBe($this->user->id);

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->code));

    $detailResponse = $this->get(route('admin.temple-gallery.detail', $gallery->code));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee($this->user->username);

    // Verify activity log
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleGallery::class)
        ->where('record_id', $gallery->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('gallery update checks optimistic locking version', function () {
    $admin1 = User::factory()->create(['username' => 'photographer_creator']);
    $admin2 = User::factory()->create(['username' => 'editor_updater']);

    $gallery = TempleGallery::create([
        'code' => 'TGL-LOCK-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Kiểm Tra Khóa',
        'slug' => 'album-kiem-tra-khoa',
        'status' => 'draft',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 1,
        'created_by' => $admin1->id,
        'updated_by' => $admin1->id,
    ]);

    $response = $this->put(route('admin.temple-gallery.update', $gallery->code), [
        'code' => $gallery->code,
        'gallery_category_id' => $this->category->id,
        'title' => 'Tiêu Đề Mới',
        'status' => 'published',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 999, // Stale version
    ]);

    $response->assertRedirect();
    $gallery->refresh();
    expect($gallery->title)->toBe('Album Kiểm Tra Khóa');

    // Submit with correct version by admin2
    $this->actingAs($admin2, 'admin');
    $successResponse = $this->put(route('admin.temple-gallery.update', $gallery->code), [
        'code' => $gallery->code,
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Đã Sửa',
        'status' => 'published',
        'display_order' => 3,
        'version' => 1,
    ]);

    $successResponse->assertRedirect(route('admin.temple-gallery.detail', $gallery->code));
    $gallery->refresh();
    expect($gallery->title)->toBe('Album Đã Sửa');
    expect($gallery->created_by)->toBe($admin1->id);
    expect($gallery->updated_by)->toBe($admin2->id);

    $detailResponse = $this->get(route('admin.temple-gallery.detail', $gallery->code));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('photographer_creator');
    $detailResponse->assertSee('editor_updater');
});

test('gallery form renders preference reference modal with category details', function () {
    $gallery = TempleGallery::create([
        'code' => 'TGL-PREF-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Tham Chiếu',
        'slug' => 'bo-suu-tap-tham-chieu',
        'status' => 'published',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.detail', $gallery->code));

    $response->assertStatus(200);
    $response->assertSee('Dữ liệu tham chiếu');
    $response->assertSee($this->category->gallery_category_name);
    $response->assertSee('data-bs-toggle="modal"', false);
});

test('gallery confirmDelete page renders delete confirmation view', function () {
    $gallery = TempleGallery::create([
        'code' => 'TGL-CONF-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Chờ Xóa',
        'slug' => 'bo-suu-tap-cho-xoa',
        'status' => 'draft',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.confirmDelete', $gallery->code));

    $response->assertStatus(200);
    $response->assertSee('Xác nhận xóa bộ sưu tập');
    $response->assertSee($gallery->title);
    $response->assertSee('DELETE PERMANENT');
});

test('gallery destroy action soft deletes the gallery', function () {
    $gallery = TempleGallery::create([
        'code' => 'TGL-DEL-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Cần Xóa',
        'slug' => 'bo-suu-tap-can-xoa',
        'status' => 'draft',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-gallery.delete', $gallery->code));

    $response->assertRedirect(route('admin.temple-gallery.index'));
    expect(TempleGallery::find($gallery->id))->toBeNull();
    expect(TempleGallery::withTrashed()->find($gallery->id))->not->toBeNull();
});

test('gallery store action uploads photos and videos within limits', function () {
    Storage::fake('public');

    $photos = [
        UploadedFile::fake()->image('photo_1.jpg'),
        UploadedFile::fake()->image('photo_2.png'),
    ];

    $videos = [
        UploadedFile::fake()->create('clip_1.mp4', 5000, 'video/mp4'),
        UploadedFile::fake()->create('clip_2.webm', 8000, 'video/webm'),
    ];

    $payload = [
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Có Media',
        'status' => 'published',
        'photos' => $photos,
        'videos' => $videos,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);

    $gallery = TempleGallery::where('title', 'Bộ Sưu Tập Có Media')->first();
    expect($gallery)->not->toBeNull();

    $items = TempleGalleryItem::where('gallery_id', $gallery->id)->get();
    expect($items->count())->toBe(4);

    $photoItems = $items->where('media_type', 'image');
    $videoItems = $items->where('media_type', 'video');

    expect($photoItems->count())->toBe(2);
    expect($videoItems->count())->toBe(2);

    foreach ($photoItems as $photoItem) {
        $path = str_replace('storage/', '', $photoItem->file_path);
        Storage::disk('public')->assertExists($path);
    }

    foreach ($videoItems as $videoItem) {
        $path = str_replace('storage/', '', $videoItem->file_path);
        Storage::disk('public')->assertExists($path);
    }

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->code));
});

test('gallery store fails validation when photos exceed 50', function () {
    Storage::fake('public');

    $photos = [];
    for ($i = 0; $i < 51; $i++) {
        $photos[] = UploadedFile::fake()->image("photo_{$i}.jpg");
    }

    $payload = [
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Quá Nhiều Ảnh',
        'status' => 'published',
        'photos' => $photos,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);
    $response->assertSessionHasErrors(['photos']);
    expect(TempleGallery::where('title', 'Album Quá Nhiều Ảnh')->exists())->toBeFalse();
});

test('gallery store fails validation when videos exceed 2', function () {
    Storage::fake('public');

    $videos = [
        UploadedFile::fake()->create('v1.mp4', 1000, 'video/mp4'),
        UploadedFile::fake()->create('v2.mp4', 1000, 'video/mp4'),
        UploadedFile::fake()->create('v3.mp4', 1000, 'video/mp4'),
    ];

    $payload = [
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Quá Nhiều Video',
        'status' => 'published',
        'videos' => $videos,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);
    $response->assertSessionHasErrors(['videos']);
    expect(TempleGallery::where('title', 'Album Quá Nhiều Video')->exists())->toBeFalse();
});

test('gallery update can remove existing items and upload new ones', function () {
    Storage::fake('public');

    $gallery = TempleGallery::create([
        'code' => 'TGL-MEDIA-001',
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Trước Khi Cập Nhật',
        'slug' => 'album-truoc-khi-cap-nhat',
        'status' => 'published',
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $existingItem1 = TempleGalleryItem::create([
        'gallery_id' => $gallery->id,
        'media_type' => 'image',
        'file_path' => 'storage/temple-gallery/photos/old1.jpg',
        'file_size' => 1024,
        'display_order' => 1,
        'is_active' => true,
    ]);

    $existingItem2 = TempleGalleryItem::create([
        'gallery_id' => $gallery->id,
        'media_type' => 'video',
        'file_path' => 'storage/temple-gallery/videos/old_video.mp4',
        'file_size' => 2048,
        'display_order' => 1,
        'is_active' => true,
    ]);

    // Update payload: remove existingItem1 (photo), upload 1 new photo and 1 new video
    $newPhoto = UploadedFile::fake()->image('new_photo.jpg');
    $newVideo = UploadedFile::fake()->create('new_video.mp4', 4000, 'video/mp4');

    $response = $this->put(route('admin.temple-gallery.update', $gallery->code), [
        'code' => $gallery->code,
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Sau Khi Cập Nhật',
        'status' => 'published',
        'version' => 1,
        'removed_item_ids' => [$existingItem1->id],
        'photos' => [$newPhoto],
        'videos' => [$newVideo],
    ]);

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->code));

    expect(TempleGalleryItem::find($existingItem1->id))->toBeNull();
    expect(TempleGalleryItem::find($existingItem2->id))->not->toBeNull();

    $currentItems = TempleGalleryItem::where('gallery_id', $gallery->id)->get();
    expect($currentItems->where('media_type', 'image')->count())->toBe(1);
    expect($currentItems->where('media_type', 'video')->count())->toBe(2); // old_video + new_video
});
