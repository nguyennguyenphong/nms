<?php

use App\Models\TempleMedia;
use App\Models\TempleMediaFolder;
use App\Models\TempleModelHasMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
    Storage::fake('public');
});

test('uploadEditor rejects invalid file types or non-images with validation message', function () {
    $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $response = $this->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(422)
        ->assertJson([
            'uploaded' => 0,
        ]);
});

test('uploadEditor rejects images larger than 10 MB', function () {
    $file = UploadedFile::fake()->image('oversized.jpg')->size(10241);

    $response = $this->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(422)
        ->assertJsonPath('uploaded', 0)
        ->assertJsonPath('error.message', 'Dung lượng ảnh tối đa không được vượt quá 10MB.');
});

test('uploadEditor validates, resizes, names, uploads and saves image to database', function () {
    $file = UploadedFile::fake()->image('Đại lễ Phật Đản 2026.png', 2400, 1600);

    $response = $this->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'uploaded',
            'fileName',
            'url',
        ]);

    $data = $response->json();
    expect($data['uploaded'])->toBe(1);

    $fileName = $data['fileName'];
    expect($fileName)->toMatch('/^[A-Za-z0-9]{40}\.png$/');

    $expectedPath = 'uploads/editor/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);

    $media = TempleMedia::where('file_name', $fileName)->first();
    expect($media)->not->toBeNull();
    expect($media->disk)->toBe('public');
    expect($media->original_name)->toBe('Đại lễ Phật Đản 2026.png');
    expect($media->is_optimized)->toBeTrue();
    expect($media->width)->toBeLessThanOrEqual(1920);

    $folder = TempleMediaFolder::find($media->folder_id);
    expect($folder)->not->toBeNull();
    expect($folder->slug)->toBe('ckeditor');
});

test('uploadEditor links to model polymorphic relation when model_type and model_id are provided', function () {
    $file = UploadedFile::fake()->image('gioi-thieu-su-kien.jpg', 800, 600);

    $response = $this->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
        'model_type' => 'App\Models\TempleEvent',
        'model_id' => 99,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $media = TempleMedia::where('file_name', $data['fileName'])->first();
    expect($media)->not->toBeNull();

    $pivot = TempleModelHasMedia::where('media_id', $media->id)->first();
    expect($pivot)->not->toBeNull();
    expect($pivot->model_type)->toBe('App\Models\TempleEvent');
    expect($pivot->model_id)->toBe(99);
    expect($pivot->collection_name)->toBe('editor');
});

test('uploadEditor formats storage path by table_name when active model_name is configured', function () {
    DB::table('models')->insert([
        'code' => 'temple_events',
        'model_name' => '/App/Models/TempleEvent',
        'table_name' => 'temple_events',
        'display_name' => 'Sự kiện chùa',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('khoa-tu-mua-he.jpg', 1200, 800);

    $response = $this->postJson(route('admin.temple-media.upload-editor', ['model_name' => 'App\Models\TempleEvent']), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    expect($fileName)->toMatch('/^[A-Za-z0-9]{40}\.jpg$/');

    $expectedPath = 'temple_events/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
    expect($data['url'])->toContain('/storage/'.$expectedPath);
});

test('uploadEditor falls back when model is inactive in models table', function () {
    DB::table('models')->insert([
        'code' => 'temple_events',
        'model_name' => '/App/Models/TempleEvent',
        'table_name' => 'temple_events',
        'display_name' => 'Sự kiện chùa',
        'is_active' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('khoa-tu-mua-he.jpg', 1200, 800);

    $response = $this->postJson(route('admin.temple-media.upload-editor', ['model_name' => 'App\Models\TempleEvent']), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    $expectedPath = 'uploads/editor/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
});

test('uploadEditor uses referer to resolve active temple_events model when model_name query is absent', function () {
    DB::table('models')->insert([
        'code' => 'temple_events',
        'model_name' => '/App/Models/TempleEvent',
        'table_name' => 'temple_events',
        'display_name' => 'Sự kiện chùa',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('anh-su-kien.jpg', 1000, 600);

    $response = $this->withHeaders([
        'referer' => 'http://127.0.0.1:8000/admin/temple-event/create',
    ])->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    $expectedPath = 'temple_events/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
});

test('uploadEditor formats storage path for TempleRetreat when model_name is App\Models\TempleRetreat', function () {
    DB::table('models')->insert([
        'code' => 'retreats',
        'model_name' => '/App/Models/TempleRetreat',
        'table_name' => 'retreats',
        'display_name' => 'Khóa tu học',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('noi-dung-khoa-tu.jpg', 1200, 800);

    $response = $this->postJson(route('admin.temple-media.upload-editor', ['model_name' => 'App\Models\TempleRetreat']), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    expect($fileName)->toMatch('/^[A-Za-z0-9]{40}\.jpg$/');

    $expectedPath = 'retreats/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
    expect($data['url'])->toContain('/storage/'.$expectedPath);
});

test('uploadEditor uses referer to resolve active retreats model when model_name query is absent', function () {
    DB::table('models')->insert([
        'code' => 'retreats',
        'model_name' => '/App/Models/TempleRetreat',
        'table_name' => 'retreats',
        'display_name' => 'Khóa tu học',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('anh-khoa-tu.jpg', 1000, 600);

    $response = $this->withHeaders([
        'referer' => 'http://127.0.0.1:8000/admin/retreat/create',
    ])->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    $expectedPath = 'retreats/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
});

test('uploadEditor formats storage path for CharityActivity when model_name is App\Models\CharityActivity', function () {
    DB::table('models')->insert([
        'code' => 'charity_activities',
        'model_name' => '/App/Models/CharityActivity',
        'table_name' => 'charity_activities',
        'display_name' => 'Hoạt động thiện nguyện',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('noi-dung-thien-nguyen.jpg', 1200, 800);

    $response = $this->postJson(route('admin.temple-media.upload-editor', ['model_name' => 'App\Models\CharityActivity']), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    expect($fileName)->toMatch('/^[A-Za-z0-9]{40}\.jpg$/');

    $expectedPath = 'charity_activities/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
    expect($data['url'])->toContain('/storage/'.$expectedPath);
});

test('uploadEditor uses referer to resolve active charity_activities model when model_name query is absent', function () {
    DB::table('models')->insert([
        'code' => 'charity_activities',
        'model_name' => '/App/Models/CharityActivity',
        'table_name' => 'charity_activities',
        'display_name' => 'Hoạt động thiện nguyện',
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = UploadedFile::fake()->image('anh-thien-nguyen.jpg', 1000, 600);

    $response = $this->withHeaders([
        'referer' => 'http://127.0.0.1:8000/admin/charity-activity/create',
    ])->postJson(route('admin.temple-media.upload-editor'), [
        'upload' => $file,
    ]);

    $response->assertStatus(200);
    $data = $response->json();

    $fileName = $data['fileName'];
    $expectedPath = 'charity_activities/'.date('Y/m').'/'.$fileName;
    Storage::disk('public')->assertExists($expectedPath);
});

test('uploadEditor is exempted from csrf token verification and handles upload without 419 error', function () {
    $file = UploadedFile::fake()->image('test-csrf-bypass.jpg', 600, 400);

    $response = $this->call('POST', route('admin.temple-media.upload-editor'), [], [], [
        'upload' => $file,
    ], [
        'HTTP_ACCEPT' => 'application/json',
    ]);

    expect($response->status())->not->toBe(419);
    $response->assertStatus(200);
    $data = $response->json();
    expect($data['uploaded'])->toBe(1);
});
