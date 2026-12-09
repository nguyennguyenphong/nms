<?php

use App\Models\ActivityLog;
use App\Models\TempleGallery;
use App\Models\TempleGalleryCategory;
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
});

test('index page lists gallery categories successfully', function () {
    TempleGalleryCategory::create([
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
})->group('legacy-blade');

test('create page renders successfully', function () {
    $response = $this->get(route('admin.temple-gallery-category.create'));

    $response->assertStatus(200);
    $response->assertSee('Tạo danh mục bộ sưu tập');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
    $response->assertDontSee('confirmDelete');
})->group('legacy-blade');

test('store action creates root category and records audit observer', function () {
    $payload = [
        'gallery_category_name' => 'Album Lễ Phật Đản',
        'description' => 'Hình ảnh đại lễ Phật Đản',
        'is_active' => true,
        'display_order' => 1,
    ];

    $response = $this->post(route('admin.temple-gallery-category.store'), $payload);

    $category = TempleGalleryCategory::where('gallery_category_name', 'Album Lễ Phật Đản')->first();

    expect($category)->not->toBeNull();
    expect($category->id)->not->toBeNull();
    expect(Str::isUuid($category->id))->toBeFalse();
    expect($category->slug)->toBe('album-le-phat-dan');
    expect($category->parent_id)->toBeNull();
    expect($category->version)->toBe(1);
    expect($category->created_by)->toBe($this->user->id);
    expect($category->updated_by)->toBe($this->user->id);

    $response->assertRedirect(route('admin.temple-gallery-category.detail', $category->id));

    $detailResponse = $this->get(route('admin.temple-gallery-category.detail', $category->id));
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
})->group('legacy-blade');

test('store and update action stores cover image in storage Y/m/d directory', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('cover_test.jpg');

    $response = $this->post(route('admin.temple-gallery-category.store'), [
        'gallery_category_name' => 'Album Có Ảnh Bìa',
        'cover_image' => $file,
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHas('type', 'success');

    $category = TempleGalleryCategory::where('gallery_category_name', 'Album Có Ảnh Bìa')->first();
    expect($category)->not->toBeNull();
    expect($category->cover_image)->not->toBeNull();
    expect($category->cover_image)->toMatch('#^storage/\d{4}/\d{2}/\d{2}/#');

    $cleanPath = ltrim(str_replace('storage/', '', $category->cover_image), '/');
    Storage::disk('public')->assertExists($cleanPath);

    // Update with new cover image
    $newFile = UploadedFile::fake()->image('new_cover.png');
    $updateResponse = $this->put(route('admin.temple-gallery-category.update', $category->id), [
        'gallery_category_name' => 'Album Có Ảnh Bìa Sửa',
        'cover_image' => $newFile,
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $updateResponse->assertSessionHas('type', 'success');

    $category->refresh();
    expect($category->cover_image)->toMatch('#^storage/\d{4}/\d{2}/\d{2}/#');
    $newCleanPath = ltrim(str_replace('storage/', '', $category->cover_image), '/');
    Storage::disk('public')->assertExists($newCleanPath);
});

test('hierarchy depth restriction enforces max 3 levels', function () {
    // Level 1: Root
    $lvl1 = TempleGalleryCategory::create([
        'slug' => 'level-1',
        'gallery_category_name' => 'Level 1 Root',
        'parent_id' => null,
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl1->getDepthLevel())->toBe(1);

    // Level 2: Child of Level 1
    $lvl2 = TempleGalleryCategory::create([
        'slug' => 'level-2',
        'gallery_category_name' => 'Level 2 Child',
        'parent_id' => $lvl1->id,
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl2->getDepthLevel())->toBe(2);

    // Level 3: Child of Level 2
    $lvl3 = TempleGalleryCategory::create([
        'slug' => 'level-3',
        'gallery_category_name' => 'Level 3 Child',
        'parent_id' => $lvl2->id,
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
    expect($lvl3->getDepthLevel())->toBe(3);

    // Attempt Level 4 via store: Child of Level 3 must be rejected
    $response = $this->post(route('admin.temple-gallery-category.store'), [
        'gallery_category_name' => 'Level 4 Attempt',
        'parent_id' => $lvl3->id,
        'is_active' => true,
        'display_order' => 1,
    ]);

    // Should redirect back with error toast
    $response->assertRedirect();
    expect(TempleGalleryCategory::where('gallery_category_name', 'Level 4 Attempt')->exists())->toBeFalse();
});

test('update action respects optimistic locking version', function () {
    $cat = TempleGalleryCategory::create([
        'slug' => 'album-test-lock',
        'gallery_category_name' => 'Album Test Lock',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    // Submit with wrong version 99
    $response = $this->put(route('admin.temple-gallery-category.update', $cat->id), [
        'gallery_category_name' => 'Tên Mới',
        'is_active' => true,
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
        'slug' => 'album-audit-test',
        'gallery_category_name' => 'Album Audit Test',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
        'created_by' => $admin1->id,
        'updated_by' => $admin1->id,
    ]);

    $this->actingAs($admin2, 'admin');

    $response = $this->put(route('admin.temple-gallery-category.update', $cat->id), [
        'gallery_category_name' => 'Album Audit Test Updated',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $response->assertRedirect(route('admin.temple-gallery-category.detail', $cat->id));

    $cat->refresh();
    expect($cat->created_by)->toBe($admin1->id);
    expect($cat->updated_by)->toBe($admin2->id);

    $detailResponse = $this->get(route('admin.temple-gallery-category.detail', $cat->id));
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('admin_creator');
    $detailResponse->assertSee('admin_updater');
})->group('legacy-blade');

test('confirmDelete page renders delete confirmation view with DELETE PERMANENT and warning alerts', function () {
    $parent = TempleGalleryCategory::create([
        'slug' => 'album-cha',
        'gallery_category_name' => 'Album Cha Cần Xóa',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $child = TempleGalleryCategory::create([
        'slug' => 'album-con',
        'gallery_category_name' => 'Album Con Thuộc Cha',
        'parent_id' => $parent->id,
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $gallery = TempleGallery::create([
        'gallery_category_id' => $parent->id,
        'title' => 'Bộ Sưu Tập Thuộc Album Cha',
        'slug' => 'bo-suu-tap-thuoc-album-cha',
        'status' => 'published',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-gallery-category.confirmDelete', $parent->id));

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
})->group('legacy-blade');

test('destroy action soft deletes category', function () {
    $cat = TempleGalleryCategory::create([
        'slug' => 'album-to-delete',
        'gallery_category_name' => 'Album To Delete',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-gallery-category.delete', $cat->id));

    $response->assertRedirect(route('admin.temple-gallery-category.index'));
    $response->assertSessionHas('type', 'success');
    expect(TempleGalleryCategory::find($cat->id))->toBeNull();
    expect(TempleGalleryCategory::withTrashed()->find($cat->id))->not->toBeNull();
});

test('inertia pages render temple gallery category index create show and delete', function () {
    $parent = TempleGalleryCategory::create([
        'slug' => 'album-cha-inertia',
        'gallery_category_name' => 'Album Cha Inertia',
        'description' => 'Mô tả danh mục cha',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    $child = TempleGalleryCategory::create([
        'slug' => 'album-con-inertia',
        'gallery_category_name' => 'Album Con Inertia',
        'parent_id' => $parent->id,
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    TempleGallery::create([
        'gallery_category_id' => $parent->id,
        'title' => 'Bộ Sưu Tập Liên Kết',
        'slug' => 'bo-suu-tap-lien-ket',
        'status' => 'published',
        'is_featured' => false,
        'display_order' => 1,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-gallery-category.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery-category/index')
            ->has('categories.data', 2)
            ->where('totalCategories', 2)
            ->where('totalActive', 2)
            ->has('filters')
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery-category.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery-category/create')
            ->has('parentCategories', 2)
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery-category.detail', $parent->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery-category/show')
            ->where('item.id', $parent->id)
            ->where('item.gallery_category_name', 'Album Cha Inertia')
            ->has('parentCategories')
            ->has('urls')
        );

    $this->get(route('admin.temple-gallery-category.confirmDelete', $parent->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-gallery-category/delete')
            ->where('item.id', $parent->id)
            ->has('children', 1)
            ->has('galleries', 1)
            ->has('urls')
        );
});

test('request validation enforces minimum 5 characters for gallery_category_name', function () {
    $response = $this->post(route('admin.temple-gallery-category.store'), [
        'gallery_category_name' => 'Abcd',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors('gallery_category_name');
    $response->assertSessionHas('type', 'error');
});
