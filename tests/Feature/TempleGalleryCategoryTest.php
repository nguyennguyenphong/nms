<?php

use App\Models\ActivityLog;
use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page lists gallery categories successfully', function () {
    TempleGalleryCategory::create([
        'code' => 'TGC-TEST-001',
        'slug' => 'hinh-anh-khoa-tu',
        'gallery_category_name' => 'Hình Ảnh Khóa Tu',
        'description' => 'Mô tả album khóa tu',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery-category.index'));

    $response->assertStatus(200);
    $response->assertSee('Hình Ảnh Khóa Tu');
    $response->assertSee('TGC-TEST-001');
});

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-gallery-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo danh mục bộ sưu tập');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
});

test('store action creates root category and records audit observer', function () {
    $payload = [
        'gallery_category_name' => 'Album Lễ Phật Đản',
        'description' => 'Hình ảnh đại lễ Phật Đản',
        'is_active' => 1,
        'display_order' => 1,
    ];

    $response = $this->post(route('admin.temple-gallery-category.store'), $payload);

    $category = TempleGalleryCategory::where('gallery_category_name', 'Album Lễ Phật Đản')->first();

    expect($category)->not->toBeNull();
    expect($category->code)->not->toBeNull();
    expect(Str::isUuid($category->code))->toBeFalse();
    expect($category->slug)->toBe('album-le-phat-dan');
    expect($category->parent_id)->toBeNull();
    expect($category->version)->toBe(1);
    expect($category->created_by)->toBe($this->user->id);
    expect($category->updated_by)->toBe($this->user->id);

    $response->assertRedirect(route('admin.temple-gallery-category.detail', $category->code));

    $detailResponse = $this->get(route('admin.temple-gallery-category.detail', $category->code));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee($this->user->username);

    $indexResponse = $this->get(route('admin.temple-gallery-category.index'));
    $indexResponse->assertStatus(200);
    $indexResponse->assertSee($this->user->username);

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleGalleryCategory::class)
        ->where('record_id', $category->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store and update action stores cover image in temple-gallery-category/cover-image directory', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('cover_test.jpg');

    $response = $this->post(route('admin.temple-gallery-category.store'), [
        'gallery_category_name' => 'Album Có Ảnh Bìa',
        'cover_image' => $file,
        'is_active' => 1,
        'display_order' => 1,
    ]);

    $category = TempleGalleryCategory::where('gallery_category_name', 'Album Có Ảnh Bìa')->first();
    expect($category)->not->toBeNull();
    expect($category->cover_image)->not->toBeNull();
    expect($category->cover_image)->toContain('temple-gallery-category/cover-image/');

    $cleanPath = ltrim(str_replace('storage/', '', $category->cover_image), '/');
    Storage::disk('public')->assertExists($cleanPath);

    // Update with new cover image
    $newFile = UploadedFile::fake()->image('new_cover.png');
    $updateResponse = $this->put(route('admin.temple-gallery-category.update', $category->code), [
        'code' => $category->code,
        'gallery_category_name' => 'Album Có Ảnh Bìa Sửa',
        'cover_image' => $newFile,
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $category->refresh();
    expect($category->cover_image)->toContain('temple-gallery-category/cover-image/');
    $newCleanPath = ltrim(str_replace('storage/', '', $category->cover_image), '/');
    Storage::disk('public')->assertExists($newCleanPath);
});

test('hierarchy depth restriction enforces max 3 levels', function () {
    // Level 1: Root
    $lvl1 = TempleGalleryCategory::create([
        'code' => 'TGC-LVL1',
        'slug' => 'level-1',
        'gallery_category_name' => 'Level 1 Root',
        'parent_id' => null,
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl1->getDepthLevel())->toBe(1);

    // Level 2: Child of Level 1
    $lvl2 = TempleGalleryCategory::create([
        'code' => 'TGC-LVL2',
        'slug' => 'level-2',
        'gallery_category_name' => 'Level 2 Child',
        'parent_id' => $lvl1->id,
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl2->getDepthLevel())->toBe(2);

    // Level 3: Child of Level 2
    $lvl3 = TempleGalleryCategory::create([
        'code' => 'TGC-LVL3',
        'slug' => 'level-3',
        'gallery_category_name' => 'Level 3 Child',
        'parent_id' => $lvl2->id,
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl3->getDepthLevel())->toBe(3);

    // Attempt Level 4 via store: Child of Level 3 must be rejected
    $response = $this->post(route('admin.temple-gallery-category.store'), [
        'gallery_category_name' => 'Level 4 Attempt',
        'parent_id' => $lvl3->id,
        'is_active' => 1,
        'display_order' => 1,
    ]);

    // Should redirect back with error toast
    $response->assertRedirect();
    expect(TempleGalleryCategory::where('gallery_category_name', 'Level 4 Attempt')->exists())->toBeFalse();
});

test('update action respects optimistic locking version', function () {
    $cat = TempleGalleryCategory::create([
        'code' => 'TGC-LOCK-001',
        'slug' => 'album-test-lock',
        'gallery_category_name' => 'Album Test Lock',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    // Submit with wrong version 99
    $response = $this->put(route('admin.temple-gallery-category.update', $cat->code), [
        'code' => $cat->code,
        'gallery_category_name' => 'Tên Mới',
        'is_active' => 1,
        'display_order' => 2,
        'version' => 99,
    ]);

    $response->assertRedirect();
    $cat->refresh();
    expect($cat->gallery_category_name)->toBe('Album Test Lock');
});

test('update action updates updater and reflects in detail view', function () {
    $admin1 = User::factory()->create(['username' => 'admin_creator']);
    $admin2 = User::factory()->create(['username' => 'admin_updater']);

    $cat = TempleGalleryCategory::create([
        'code' => 'TGC-AUDIT-001',
        'slug' => 'album-audit-test',
        'gallery_category_name' => 'Album Audit Test',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
        'created_by' => $admin1->id,
        'updated_by' => $admin1->id,
    ]);

    $this->actingAs($admin2, 'admin');

    $response = $this->put(route('admin.temple-gallery-category.update', $cat->code), [
        'code' => $cat->code,
        'gallery_category_name' => 'Album Audit Test Updated',
        'is_active' => 1,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response->assertRedirect(route('admin.temple-gallery-category.detail', $cat->code));

    $cat->refresh();
    expect($cat->created_by)->toBe($admin1->id);
    expect($cat->updated_by)->toBe($admin2->id);

    $detailResponse = $this->get(route('admin.temple-gallery-category.detail', $cat->code));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('admin_creator');
    $detailResponse->assertSee('admin_updater');
});

test('confirmDelete page renders delete confirmation view with DELETE PERMANENT and warning alerts', function () {
    $parent = TempleGalleryCategory::create([
        'code' => 'TGC-CONF-001',
        'slug' => 'album-cha',
        'gallery_category_name' => 'Album Cha Cần Xóa',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $child = TempleGalleryCategory::create([
        'code' => 'TGC-CONF-002',
        'slug' => 'album-con',
        'gallery_category_name' => 'Album Con Thuộc Cha',
        'parent_id' => $parent->id,
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $gallery = TempleGallery::create([
        'code' => 'TGL-CONF-001',
        'gallery_category_id' => $parent->id,
        'title' => 'Bộ Sưu Tập Thuộc Album Cha',
        'slug' => 'bo-suu-tap-thuoc-album-cha',
        'status' => 'published',
        'is_featured' => 0,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery-category.confirmDelete', $parent->code));

    $response->assertStatus(200);
    $response->assertSee('Yêu cầu xác nhận xóa');
    $response->assertSee('Album Cha Cần Xóa');
    $response->assertSee('TGC-CONF-001');
    $response->assertSee('Danh mục đang chứa bộ sưu tập!');
    $response->assertSee('Bộ Sưu Tập Thuộc Album Cha');
    $response->assertSee('TGL-CONF-001');
    $response->assertSee('Album Con Thuộc Cha');
    $response->assertSee('DELETE PERMANENT');
    $response->assertSee('Xác nhận xóa danh mục');
});

test('destroy action soft deletes category', function () {
    $cat = TempleGalleryCategory::create([
        'code' => 'TGC-DEL-001',
        'slug' => 'album-to-delete',
        'gallery_category_name' => 'Album To Delete',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-gallery-category.delete', $cat->code));

    $response->assertRedirect(route('admin.temple-gallery-category.index'));
    expect(TempleGalleryCategory::find($cat->id))->toBeNull();
    expect(TempleGalleryCategory::withTrashed()->find($cat->id))->not->toBeNull();
});
