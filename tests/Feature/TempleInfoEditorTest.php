<?php

use App\Models\TempleInfo;
use App\Models\TempleMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
    Storage::fake('public');
    Queue::fake();

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'name' => 'Chùa Long Khánh',
        'address' => '123 Đường Phật Giáo',
        'founding_year' => 1900,
        'description' => 'Mô tả ngắn',
        'history' => '<p>Lịch sử hình thành.</p>',
        'open_hours' => '08:00',
        'close_hours' => '17:00',
        'phone' => '0123456789',
        'email' => 'contact@example.test',
        'contact_person' => 'Người liên hệ',
        'logo' => UploadedFile::fake()->image('temple-logo.jpg'),
        'slogan' => 'Từ bi và trí tuệ',
        'map_embedded' => '<iframe src="https://maps.google.com/example"></iframe>',
    ], $overrides);
});

test('temple info form removes slug input and configures full editor for two validated images', function () {
    $response = $this->get(route('admin.temple-info.index'));

    $response->assertOk()
        ->assertDontSee('Đường dẫn tĩnh')
        ->assertDontSee('name="slug"', false)
        ->assertSee('data-editor-mode="full"', false)
        ->assertSee('data-model-name="App\Models\TempleInfo"', false)
        ->assertSee('data-max-images="2"', false)
        ->assertSee('data-max-image-size-bytes="10485760"', false)
        ->assertSee('data-accepted-image-types="jpg,jpeg,png,gif,webp"', false)
        ->assertSee('Tối đa 2 ảnh; mỗi ảnh không quá 10 MB', false);
});

test('store generates internal slug and allows empty direction fields', function () {
    $this->post(route('admin.temple-info.store'), ($this->validPayload)())
        ->assertRedirect(route('admin.temple-info.index'));

    $templeInfo = TempleInfo::query()->firstOrFail();
    $logoDiskPath = str_replace('storage/', '', $templeInfo->logo);

    expect($templeInfo->slug)->toBe('chua-long-khanh')
        ->and($templeInfo->future_direction_title)->toBe('')
        ->and($templeInfo->orientation_slogan)->toBe('')
        ->and($templeInfo->orientation_content)->toBe('')
        ->and($templeInfo->logo)->toStartWith('storage/temple-info/')
        ->and(basename($templeInfo->logo))->toMatch('/^[A-Za-z0-9]{40}\.jpg$/')
        ->and(Storage::disk('public')->exists($logoDiskPath))->toBeTrue();
});

test('history rejects more than two images and external images that bypass upload validation', function () {
    $this->post(route('admin.temple-info.store'), ($this->validPayload)([
        'history' => '<p>Giới thiệu.</p>'.str_repeat('<img src="https://example.test/temple.jpg">', 3),
    ]))->assertSessionHasErrors(['history']);

    $this->post(route('admin.temple-info.store'), ($this->validPayload)([
        'history' => '<p>Giới thiệu.</p><img src="https://example.test/unvalidated.jpg">',
    ]))->assertSessionHasErrors(['history']);

    expect(TempleInfo::query()->count())->toBe(0);
});

test('history accepts an uploaded temple info image and preserves its HTML', function () {
    $upload = $this->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => UploadedFile::fake()->image('temple-history.png', 1200, 800),
        'model_name' => 'App\Models\TempleInfo',
    ])->assertOk();

    $imageUrl = $upload->json('url');
    $this->post(route('admin.temple-info.store'), ($this->validPayload)([
        'history' => '<p>Giới thiệu.</p><figure class="image"><img src="'.$imageUrl.'" alt="Chùa"></figure>',
    ]))->assertRedirect(route('admin.temple-info.index'));

    $templeInfo = TempleInfo::query()->firstOrFail();
    $media = TempleMedia::query()->where('url', $imageUrl)->firstOrFail();

    expect($templeInfo->history)->toContain('<img')
        ->and($media->path)->toStartWith('temple_info/'.now()->format('Y/m/d').'/');
});

test('update preserves the internal slug when the form does not submit it', function () {
    $legacyHistory = '<p>Lịch sử cũ.</p><img src="https://legacy.example/temple.jpg">';
    $templeInfo = TempleInfo::query()->create([
        'code' => 'TEMPLE-INFO-TEST',
        'slug' => 'kept-internal-slug',
        'name' => 'Tên chùa cũ',
        'slogan' => 'Khẩu hiệu',
        'address' => '123 Đường Phật Giáo',
        'history' => $legacyHistory,
        'open_hours' => '08:00:00',
        'close_hours' => '17:00:00',
    ]);

    $this->put(route('admin.temple-info.update', $templeInfo->code), ($this->validPayload)([
        'name' => 'Tên chùa mới',
        'history' => $legacyHistory,
        'logo' => null,
        'version' => 1,
    ]))->assertRedirect(route('admin.temple-info.index'));

    expect($templeInfo->fresh()->slug)->toBe('kept-internal-slug')
        ->and($templeInfo->fresh()->name)->toBe('Tên chùa mới')
        ->and($templeInfo->fresh()->history)->toContain('legacy.example');
});

test('update replaces, preserves identical, and removes logo using TempleEvent-style storage', function () {
    $disk = Storage::disk('public');
    $oldLogoFile = UploadedFile::fake()->image('old-logo.jpg');
    $oldLogoPath = 'temple-info/logo/old-logo.jpg';
    $disk->put($oldLogoPath, file_get_contents($oldLogoFile->getRealPath()));

    $templeInfo = TempleInfo::query()->create([
        'code' => 'TEMPLE-INFO-LOGO-TEST',
        'slug' => 'temple-info-logo-test',
        'name' => 'Tên chùa',
        'slogan' => 'Khẩu hiệu',
        'address' => '123 Đường Phật Giáo',
        'history' => '<p>Lịch sử.</p>',
        'open_hours' => '08:00:00',
        'close_hours' => '17:00:00',
        'logo' => $oldLogoPath,
        'version' => 1,
    ]);

    $replacementLogo = UploadedFile::fake()->image('new-logo.png');
    $replacementPayload = ($this->validPayload)([
        'logo' => $replacementLogo,
        'version' => 1,
    ]);

    $this->put(route('admin.temple-info.update', $templeInfo->code), $replacementPayload)
        ->assertRedirect(route('admin.temple-info.index'));

    $templeInfo->refresh();
    $replacementPath = str_replace('storage/', '', $templeInfo->logo);

    expect($templeInfo->logo)->toStartWith('storage/temple-info/')
        ->and($disk->exists($replacementPath))->toBeTrue()
        ->and($disk->exists($oldLogoPath))->toBeFalse();

    $this->put(route('admin.temple-info.update', $templeInfo->code), ($this->validPayload)([
        'logo' => $replacementLogo,
        'version' => $templeInfo->version,
    ]))->assertRedirect(route('admin.temple-info.index'));

    expect($templeInfo->fresh()->logo)->toBe('storage/'.$replacementPath)
        ->and($disk->exists($replacementPath))->toBeTrue();

    $this->put(route('admin.temple-info.update', $templeInfo->code), ($this->validPayload)([
        'logo' => null,
        'logo_removed' => '1',
        'version' => $templeInfo->fresh()->version,
    ]))->assertRedirect(route('admin.temple-info.index'));

    expect($templeInfo->fresh()->logo)->toBeNull()
        ->and($disk->exists($replacementPath))->toBeFalse();
});
