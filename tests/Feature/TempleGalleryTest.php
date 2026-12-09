<?php

use App\Models\ActivityLog;
use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory;
use App\Models\TempleGalleryItem;
use App\Models\TempleMedia;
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

    $this->category = TempleGalleryCategory::create([
        'gallery_category_name' => 'Lễ Hội Phật Giáo',
        'slug' => 'le-hoi-phat-giao',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('gallery index page lists galleries correctly', function () {
    TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản PL.2570',
        'slug' => 'dai-le-phat-dan-pl2570',
        'status' => 'published',
        'is_featured' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.index'));

    $response->assertStatus(200);
    $response->assertSee('Đại Lễ Phật Đản PL.2570');
    $response->assertSee('TGL-INDEX-001');
})->group('legacy-blade');

test('gallery create page loads active categories', function () {
    $response = $this->get(route('admin.temple-gallery.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo bộ sưu tập hình ảnh');
    $response->assertSee('Lễ Hội Phật Giáo');
})->group('legacy-blade');

test('gallery store action creates gallery with a unique slug and database ID', function () {
    $payload = [
        'gallery_category_id' => $this->category->id,
        'title' => 'Khóa Tu Một Ngày An Lạc',
        'description' => 'Mô tả tóm tắt bộ sưu tập',
        'event_date' => '2026-06-20',
        'location' => 'Chùa Long Khánh',
        'photographer' => 'Ban Truyền Thông',
        'status' => 'published',
        'is_featured' => true,
        'display_order' => 2,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);

    $gallery = TempleGallery::where('title', 'Khóa Tu Một Ngày An Lạc')->first();

    expect($gallery)->not->toBeNull();
    expect($gallery->id)->not->toBeNull();
    expect(Str::isUuid($gallery->id))->toBeFalse();
    expect($gallery->slug)->toBe('khoa-tu-mot-ngay-an-lac');
    expect($gallery->location)->toBe('Chùa Long Khánh');
    expect($gallery->photographer)->toBe('Ban Truyền Thông');
    expect($gallery->is_featured)->toBeTrue();
    expect($gallery->status)->toBe('published');
    expect($gallery->version)->toBe(1);
    expect($gallery->created_by)->toBe($this->user->id);
    expect($gallery->updated_by)->toBe($this->user->id);

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->id));

    $detailResponse = $this->get(route('admin.temple-gallery.detail', $gallery->id));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee($this->user->username);

    // Verify activity log
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleGallery::class)
        ->where('record_id', $gallery->id)
        ->exists();

    expect($logExists)->toBeTrue();
})->group('legacy-blade');

test('gallery update checks optimistic locking version', function () {
    $admin1 = User::factory()->create(['username' => 'photographer_creator']);
    $admin2 = User::factory()->create(['username' => 'editor_updater']);

    $gallery = TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Kiểm Tra Khóa',
        'slug' => 'album-kiem-tra-khoa',
        'description' => 'Mô tả kiểm tra khóa',
        'status' => 'draft',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
        'created_by' => $admin1->id,
        'updated_by' => $admin1->id,
    ]);

    TempleGalleryItem::create([
        'gallery_id' => $gallery->id,
        'media_type' => 'image',
        'file_path' => 'storage/2026/12/09/lock-check.jpg',
        'file_size' => 1024,
        'display_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->put(route('admin.temple-gallery.update', $gallery->id), [
        'gallery_category_id' => $this->category->id,
        'title' => 'Tiêu Đề Mới',
        'description' => 'Mô tả mới',
        'status' => 'published',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 999, // Stale version
    ]);

    $response->assertRedirect();
    $gallery->refresh();
    expect($gallery->title)->toBe('Album Kiểm Tra Khóa');

    // Submit with correct version by admin2
    $this->actingAs($admin2, 'admin');
    $successResponse = $this->put(route('admin.temple-gallery.update', $gallery->id), [
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Đã Sửa',
        'description' => 'Mô tả đã sửa',
        'status' => 'published',
        'display_order' => 3,
        'version' => 1,
    ]);

    $successResponse->assertRedirect(route('admin.temple-gallery.detail', $gallery->id));
    $gallery->refresh();
    expect($gallery->title)->toBe('Album Đã Sửa');
    expect($gallery->created_by)->toBe($admin1->id);
    expect($gallery->updated_by)->toBe($admin2->id);

    $detailResponse = $this->get(route('admin.temple-gallery.detail', $gallery->id));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('photographer_creator');
    $detailResponse->assertSee('editor_updater');
})->group('legacy-blade');

test('gallery form renders preference reference modal with category details', function () {
    $gallery = TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Tham Chiếu',
        'slug' => 'bo-suu-tap-tham-chieu',
        'status' => 'published',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.detail', $gallery->id));

    $response->assertStatus(200);
    $response->assertSee('Dữ liệu tham chiếu');
    $response->assertSee($this->category->gallery_category_name);
    $response->assertSee('data-bs-toggle="modal"', false);
})->group('legacy-blade');

test('gallery confirmDelete page renders delete confirmation view', function () {
    $gallery = TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Chờ Xóa',
        'slug' => 'bo-suu-tap-cho-xoa',
        'status' => 'draft',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery.confirmDelete', $gallery->id));

    $response->assertStatus(200);
    $response->assertSee('Xác nhận xóa bộ sưu tập');
    $response->assertSee($gallery->title);
    $response->assertSee('DELETE PERMANENT');
})->group('legacy-blade');

test('gallery destroy action soft deletes the gallery, items, and temple media', function () {
    $gallery = TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Cần Xóa',
        'slug' => 'bo-suu-tap-can-xoa',
        'thumbnail' => 'storage/temple-gallery/photos/deleted-thumb.jpg',
        'status' => 'draft',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
    ]);

    $item = TempleGalleryItem::create([
        'gallery_id' => $gallery->id,
        'media_type' => 'image',
        'file_path' => 'storage/temple-gallery/photos/deleted-item.jpg',
        'file_size' => 1024,
        'display_order' => 1,
        'is_active' => true,
    ]);

    TempleMedia::create([
        'disk' => 'public',
        'path' => 'temple-gallery/photos/deleted-thumb.jpg',
        'url' => 'storage/temple-gallery/photos/deleted-thumb.jpg',
        'file_name' => 'deleted-thumb.jpg',
        'original_name' => 'deleted-thumb.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'size' => 1024,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    TempleMedia::create([
        'disk' => 'public',
        'path' => 'temple-gallery/photos/deleted-item.jpg',
        'url' => 'storage/temple-gallery/photos/deleted-item.jpg',
        'file_name' => 'deleted-item.jpg',
        'original_name' => 'deleted-item.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'size' => 1024,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $response = $this->delete(route('admin.temple-gallery.delete', $gallery->id));

    $response->assertRedirect(route('admin.temple-gallery.index'));
    expect(TempleGallery::find($gallery->id))->toBeNull();
    expect(TempleGallery::withTrashed()->find($gallery->id))->not->toBeNull();
    $this->assertSoftDeleted('temple_gallery_items', ['id' => $item->id]);
    $this->assertSoftDeleted('temple_media', ['path' => 'temple-gallery/photos/deleted-thumb.jpg']);
    $this->assertSoftDeleted('temple_media', ['path' => 'temple-gallery/photos/deleted-item.jpg']);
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
        'description' => 'Mô tả bộ sưu tập có media',
        'status' => 'published',
        'photos' => $photos,
        'videos' => $videos,
    ];

    $response = $this->post(route('admin.temple-gallery.store'), $payload);

    $gallery = TempleGallery::where('title', 'Bộ Sưu Tập Có Media')->first();
    expect($gallery)->not->toBeNull();
    expect($gallery->event_date?->toDateString())->toBe(now()->toDateString());

    $items = TempleGalleryItem::where('gallery_id', $gallery->id)->get();
    expect($items->count())->toBe(4);

    $photoItems = $items->where('media_type', 'image');
    $videoItems = $items->where('media_type', 'video');

    expect($photoItems->count())->toBe(2);
    expect($videoItems->count())->toBe(2);
    expect($gallery->thumbnail)->toBe($photoItems->first()->file_path);
    expect($gallery->banner)->toBe($photoItems->first()->file_path);

    foreach ($photoItems as $photoItem) {
        $path = str_replace('storage/', '', $photoItem->file_path);
        Storage::disk('public')->assertExists($path);
    }

    foreach ($videoItems as $videoItem) {
        $path = str_replace('storage/', '', $videoItem->file_path);
        Storage::disk('public')->assertExists($path);
    }

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->id));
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

    TempleMedia::create([
        'disk' => 'public',
        'path' => 'temple-gallery/photos/old1.jpg',
        'url' => 'storage/temple-gallery/photos/old1.jpg',
        'file_name' => 'old1.jpg',
        'original_name' => 'old1.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'size' => 1024,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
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

    $response = $this->put(route('admin.temple-gallery.update', $gallery->id), [
        'gallery_category_id' => $this->category->id,
        'title' => 'Album Sau Khi Cập Nhật',
        'description' => 'Mô tả sau khi cập nhật',
        'status' => 'published',
        'version' => 1,
        'removed_item_ids' => [$existingItem1->id],
        'photos' => [$newPhoto],
        'videos' => [$newVideo],
    ]);

    $response->assertRedirect(route('admin.temple-gallery.detail', $gallery->id));

    expect(TempleGalleryItem::find($existingItem1->id))->toBeNull();
    expect(TempleGalleryItem::find($existingItem2->id))->not->toBeNull();
    $this->assertSoftDeleted('temple_media', ['path' => 'temple-gallery/photos/old1.jpg']);

    $currentItems = TempleGalleryItem::where('gallery_id', $gallery->id)->get();
    expect($currentItems->where('media_type', 'image')->count())->toBe(1);
    expect($currentItems->where('media_type', 'video')->count())->toBe(2); // old_video + new_video
});

test('inertia pages render temple gallery index create show and delete', function () {
    $gallery = TempleGallery::create([
        'gallery_category_id' => $this->category->id,
        'title' => 'Bộ Sưu Tập Inertia',
        'slug' => 'bo-suu-tap-inertia',
        'description' => 'Mô tả bộ sưu tập',
        'status' => 'published',
        'is_featured' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-gallery.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery/index')
            ->has('galleries.data', 1)
            ->where('totalGalleries', 1)
            ->where('totalActive', 1)
            ->has('categories')
            ->has('publicationStatuses')
            ->has('filters')
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery/create')
            ->has('categories')
            ->has('publicationStatuses')
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery.detail', $gallery->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery/show')
            ->where('item.id', $gallery->id)
            ->where('item.title', 'Bộ Sưu Tập Inertia')
            ->has('categories')
            ->has('publicationStatuses')
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery.confirmDelete', $gallery->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery/delete')
            ->where('item.id', $gallery->id)
            ->where('itemsCount', 0)
            ->has('urls')
        );
});

test('request validation enforces required description and at least 1 photo', function () {
    $response = $this->post(route('admin.temple-gallery.store'), [
        'gallery_category_id' => $this->category->id,
        'title' => 'Abcd',
        'status' => 'published',
    ]);

    $response->assertSessionHasErrors(['title', 'description', 'photos']);
    $response->assertSessionHas('type', 'error');
});
