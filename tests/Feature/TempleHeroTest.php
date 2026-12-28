<?php

declare(strict_types=1);

use App\Models\Role;
use App\Models\TempleHero;
use App\Models\TempleMenu;
use App\Models\TempleNews;
use App\Models\TempleNewsCategory;
use App\Models\User;
use App\Modules\User\Application\Services\Hero\TempleHeroDisplayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['is_active' => true]);
    $role = Role::query()->firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->user->roles()->attach($role->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->user, 'admin');

    $this->menu = TempleMenu::query()->create([
        'title' => ['vi' => 'Trang chủ'],
        'slug' => 'web-home-test',
        'link' => '/',
        'guard_name' => 'web',
        'is_active' => true,
    ]);
});

test('index page lists temple heroes with deferred stats', function () {
    TempleHero::query()->create([
        'title' => 'Banner Đại lễ Phật Đản',
        'slug' => 'banner-dai-le-phat-dan',
        'menu_id' => $this->menu->id,
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ]);

    $response = $this->get(route('admin.temple-heroes.index'));

    $response->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-heroes/index')
            ->has('items.data', 1)
            ->where('items.data.0.title', 'Banner Đại lễ Phật Đản')
            ->loadDeferredProps(fn (Assert $reload) => $reload
                ->where('stats.total', 1)
                ->where('stats.active', 1)
                ->where('stats.inactive', 0)
                ->where('stats.deleted', 0)
            )
        );
});

test('create page renders form options', function () {
    $adminMenu = TempleMenu::query()->create([
        'title' => ['vi' => 'Admin Dashboard'],
        'slug' => 'admin-dashboard-test',
        'link' => 'admin.dashboard.index',
        'guard_name' => 'admin',
        'is_active' => true,
    ]);

    $this->get(route('admin.temple-heroes.create'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-heroes/create')
            ->has('menuOptions', 1)
            ->where('menuOptions.0.value', (string) $this->menu->id)
            ->has('heroModeOptions', 6)
            ->has('sourceTypeOptions', 10)
            ->has('urls.store')
        );

    expect($adminMenu->id)->not->toBe($this->menu->id);
});

test('store creates temple hero, clears menu cache, and redirects to show', function () {
    $displayService = app(TempleHeroDisplayService::class);
    expect($displayService->getActiveHeroes($this->menu->id))->toBeEmpty();

    $response = $this->post(route('admin.temple-heroes.store'), [
        'title' => 'Khóa Tu Mùa Xuân 2026',
        'slug' => 'khoa-tu-mua-xuan-2026',
        'menu_id' => $this->menu->id,
        'display_type' => 1,
        'hero_mode' => 'carousel',
        'description' => 'Thông điệp tu học mùa xuân',
        'background_image' => '/storage/heroes/spring.jpg',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'cta_text' => 'Đăng ký ngay',
        'cta_link' => '/nghi-le-khoa-tu',
        'overlay_opacity' => 45,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 1,
        'items' => [
            [
                'title' => 'Slide 1',
                'subtitle' => 'An lạc từng hơi thở',
                'image' => 'https://example.com/slide1.jpg',
                'link' => '/phap-am',
            ],
        ],
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ]);

    $hero = TempleHero::query()->where('slug', 'khoa-tu-mua-xuan-2026')->first();
    expect($hero)->not->toBeNull();

    $response->assertRedirect(route('admin.temple-heroes.show', ['id' => $hero->id]));

    $cachedHeroes = $displayService->getActiveHeroes($this->menu->id);
    expect($cachedHeroes)->toHaveCount(1)
        ->and($cachedHeroes[0]['title'])->toBe('Khóa Tu Mùa Xuân 2026')
        ->and($cachedHeroes[0]['items'])->toHaveCount(1);
});

test('store rejects unsafe javascript urls and invalid hex colors', function () {
    $response = $this->post(route('admin.temple-heroes.store'), [
        'title' => 'Hero XSS Test',
        'slug' => 'hero-xss-test',
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'background_color' => 'not-a-color',
        'text_color' => '#ffffff',
        'cta_link' => 'javascript:alert(1)',
        'background_image' => 'data:text/html,<script>alert(1)</script>',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 0,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ]);

    $response->assertSessionHasErrors([
        'background_color',
        'cta_link',
        'background_image',
    ]);
});

test('show, update, confirm delete, destroy, and soft-delete restore work cleanly', function () {
    $hero = TempleHero::query()->create([
        'title' => 'Banner Cũ',
        'slug' => 'banner-cu',
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ]);

    $this->get(route('admin.temple-heroes.show', ['id' => $hero->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-heroes/show')
            ->where('item.title', 'Banner Cũ')
        );

    $this->put(route('admin.temple-heroes.update', ['id' => $hero->id]), [
        'title' => 'Banner Mới Cập Nhật',
        'slug' => 'banner-cu',
        'display_type' => 1,
        'hero_mode' => 'color_text',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 2,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ])->assertRedirect(route('admin.temple-heroes.show', ['id' => $hero->id]));

    expect($hero->fresh()->title)->toBe('Banner Mới Cập Nhật');

    $this->get(route('admin.temple-heroes.confirmDelete', ['id' => $hero->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-heroes/delete')
            ->where('item.id', $hero->id)
        );

    $this->delete(route('admin.temple-heroes.destroy', ['id' => $hero->id]))
        ->assertRedirect(route('admin.temple-heroes.index'));

    expect(TempleHero::query()->find($hero->id))->toBeNull();
    expect(TempleHero::withTrashed()->find($hero->id))->not->toBeNull();

    // Recreate with same slug restores soft-deleted record cleanly
    $this->post(route('admin.temple-heroes.store'), [
        'title' => 'Banner Khôi Phục',
        'slug' => 'banner-cu',
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 0,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ])->assertRedirect(route('admin.temple-heroes.show', ['id' => $hero->id]));

    expect(TempleHero::query()->find($hero->id)?->title)->toBe('Banner Khôi Phục');
});

test('display service resolves latest_news source items using real schema columns', function () {
    $category = TempleNewsCategory::query()->create([
        'news_category_name' => 'Phật sự',
        'slug' => 'phat-su',
        'is_active' => true,
    ]);

    TempleNews::query()->create([
        'category_id' => $category->id,
        'author_id' => $this->user->id,
        'title' => 'Tin Phật sự mới',
        'slug' => 'tin-phat-su-moi',
        'summary' => 'Tóm tắt tin Phật sự',
        'content' => 'Nội dung tin Phật sự',
        'thumbnail' => '/storage/news/thumb.jpg',
        'status' => 'published',
        'published_at' => now(),
    ]);

    TempleHero::query()->create([
        'title' => 'Hero Tin Tự Động',
        'slug' => 'hero-tin-tu-dong',
        'display_type' => 1,
        'hero_mode' => 'carousel',
        'source_type' => 'latest_news',
        'source_limit' => 3,
        'is_active' => true,
    ]);

    $displayService = app(TempleHeroDisplayService::class);
    $displayService->clearCache();

    $heroes = $displayService->getActiveHeroes();
    expect($heroes)->toHaveCount(1)
        ->and($heroes[0]['items'])->toHaveCount(1)
        ->and($heroes[0]['items'][0]['title'])->toBe('Tin Phật sự mới')
        ->and($heroes[0]['items'][0]['image'])->toBe('/storage/news/thumb.jpg');
});

test('unauthorized admin user receives 403 on temple heroes routes', function () {
    $guestAdmin = User::factory()->create();
    $this->actingAs($guestAdmin, 'admin');

    $this->get(route('admin.temple-heroes.index'))
        ->assertStatus(403);
});

test('store and update handle uploaded background image and removal like temple event', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('hero-banner.jpg', 1200, 600);

    $this->post(route('admin.temple-heroes.store'), [
        'title' => 'Hero Upload Ảnh',
        'slug' => 'hero-upload-anh',
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'background_image' => $file,
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 0,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ])->assertRedirect();

    $hero = TempleHero::query()->where('slug', 'hero-upload-anh')->first();
    expect($hero)->not->toBeNull()
        ->and($hero->background_image)->toStartWith('storage/');

    $storedPath = str_replace('storage/', '', (string) $hero->background_image);
    Storage::disk('public')->assertExists($storedPath);

    // Updating another field while keeping existing storage/... background_image must pass validation
    $this->put(route('admin.temple-heroes.update', ['id' => $hero->id]), [
        'title' => 'Hero Upload Ảnh Đã Cập Nhật',
        'slug' => 'hero-upload-anh',
        'hero_mode' => 'carousel',
        'background_image' => $hero->background_image,
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 0,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ])->assertSessionHasNoErrors()->assertRedirect();

    $hero->refresh();
    expect($hero->title)->toBe('Hero Upload Ảnh Đã Cập Nhật')
        ->and($hero->display_type)->toBe(6)
        ->and($hero->background_image)->toBe('storage/'.$storedPath);

    // Removing background_image deletes stored file and sets column to null
    $this->put(route('admin.temple-heroes.update', ['id' => $hero->id]), [
        'title' => 'Hero Upload Ảnh Đã Cập Nhật',
        'slug' => 'hero-upload-anh',
        'display_type' => 1,
        'hero_mode' => 'image_text',
        'remove_background_image' => true,
        'background_color' => '#7c2d12',
        'text_color' => '#ffffff',
        'overlay_opacity' => 40,
        'marquee_speed' => 30,
        'autoplay_interval' => 5000,
        'display_order' => 0,
        'source_type' => 'manual',
        'source_limit' => 5,
        'is_active' => true,
    ])->assertRedirect();

    $hero->refresh();
    expect($hero->background_image)->toBeNull();
    Storage::disk('public')->assertMissing($storedPath);
});
