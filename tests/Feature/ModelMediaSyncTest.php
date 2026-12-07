<?php

use App\Models\TempleEvent;
use App\Models\TempleEventCategory;
use App\Models\TempleMedia;
use App\Models\TempleMediaFolder;
use App\Models\TempleModelHasMedia;
use App\Models\User;
use App\Modules\Admin\Application\Services\Media\ModelMediaSyncService;
use App\Modules\Admin\Application\Services\TempleEvent\TempleEventService;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use App\Modules\Admin\Infrastructure\Jobs\SyncModelMediaJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['is_active' => true]);
    $this->actingAs($this->user, 'admin');

    $this->category = TempleEventCategory::create([
        'event_category_name' => 'Lễ hội Test',
        'slug' => 'le-hoi-test',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);
});

test('creating and updating temple event dispatches async media sync job', function () {
    Queue::fake();
    Storage::fake('public');

    $thumb = UploadedFile::fake()->image('thumb.jpg', 400, 300);

    $this->post(route('admin.temple-event.store'), [
        'event_category_id' => $this->category->id,
        'title' => 'Đại lễ Phật Đản Async Media',
        'description' => 'Mô tả ngắn cho sự kiện',
        'content' => '<p>Nội dung có ảnh</p><img src="/storage/2026/12/07/sample.jpg" alt="sample" />',
        'event_type' => EventType::BuddhaBirthday->value,
        'location' => 'Chánh điện Chùa Long Khánh',
        'start_date' => now()->addDays(2)->toDateTimeString(),
        'end_date' => now()->addDays(3)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Thầy Trụ Trì',
        'contact_phone' => '0909123456',
        'contact_email' => 'contact@temple.test',
        'thumbnail' => $thumb,
    ])->assertRedirect()->assertSessionHasNoErrors();

    Queue::assertPushed(SyncModelMediaJob::class, function (SyncModelMediaJob $job): bool {
        return $job->modelType === TempleEvent::class
            && $job->collections['thumbnail'] !== []
            && $job->collections['content_media'] === ['2026/12/07/sample.jpg'];
    });

    $event = TempleEvent::query()->firstOrFail();

    $this->put(route('admin.temple-event.update', $event->id), [
        'event_category_id' => $this->category->id,
        'title' => 'Đại lễ Phật Đản Async Media Updated',
        'description' => 'Mô tả ngắn cập nhật',
        'content' => '<p>Không còn ảnh</p>',
        'event_type' => EventType::BuddhaBirthday->value,
        'location' => 'Chánh điện Chùa Long Khánh',
        'start_date' => now()->addDays(2)->toDateTimeString(),
        'end_date' => now()->addDays(3)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Thầy Trụ Trì',
        'contact_phone' => '0909123456',
        'contact_email' => 'contact@temple.test',
        'remove_thumbnail' => true,
        'version' => $event->version,
    ])->assertRedirect()->assertSessionHasNoErrors();

    Queue::assertPushed(SyncModelMediaJob::class, 2);
});

test('media sync preserves Y/m/d paths and never deletes historical records in the 3 media tables', function () {
    Storage::fake('public');

    $datePath = now()->format('Y/m/d');
    $thumbPath = "temple-events/{$datePath}/thumb-1.jpg";
    $videoPath = "{$datePath}/sermon.mp4";
    $audioPath = "{$datePath}/chant.mp3";
    $docPath = "{$datePath}/schedule.pdf";

    Storage::disk('public')->put($thumbPath, UploadedFile::fake()->image('thumb.jpg', 200, 100)->getContent());
    Storage::disk('public')->put($videoPath, 'fake-video-bytes');
    Storage::disk('public')->put($audioPath, 'fake-audio-bytes');
    Storage::disk('public')->put($docPath, '%PDF-1.4 fake');

    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện đồng bộ media',
        'slug' => 'su-kien-dong-bo-media',
        'description' => 'Mô tả',
        'content' => "<img src=\"/storage/{$thumbPath}\" /><video controls><source src=\"/storage/{$videoPath}\" type=\"video/mp4\" /></video><audio controls><source src=\"/storage/{$audioPath}\" type=\"audio/mpeg\" /></audio><a href=\"/storage/{$docPath}\">PDF</a>",
        'event_type' => EventType::Ceremony->value,
        'location' => 'Chánh điện Chùa Long Khánh',
        'start_date' => now()->addDays(2),
        'end_date' => now()->addDays(3),
        'status' => EventStatus::PUBLISHED->value,
        'thumbnail' => "storage/{$thumbPath}",
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    /** @var ModelMediaSyncService $syncService */
    $syncService = app(ModelMediaSyncService::class);
    $folderConfig = [
        'slug' => 'su-kien-chua',
        'name' => 'Sự kiện chùa',
        'path' => 'temple-events',
    ];

    $syncService->sync(
        modelType: TempleEvent::class,
        modelId: $event->id,
        collections: [
            'thumbnail' => [$thumbPath],
            'content_media' => [$videoPath, $audioPath, $docPath],
        ],
        folderConfig: $folderConfig,
        actorId: $this->user->id,
        labelPrefix: $event->title,
    );

    expect(TempleMediaFolder::query()->where('slug', 'su-kien-chua')->exists())->toBeTrue();
    expect(TempleMedia::query()->where('path', $thumbPath)->exists())->toBeTrue();
    expect(TempleMedia::query()->where('path', $videoPath)->exists())->toBeTrue();
    expect(TempleMedia::query()->where('path', $audioPath)->exists())->toBeTrue();
    expect(TempleMedia::query()->where('path', $docPath)->exists())->toBeTrue();
    expect(TempleModelHasMedia::query()->where('model_type', TempleEvent::class)->where('model_id', $event->id)->count())->toBe(4);

    // Updating event without thumbnail & video keeps all historical media records intact
    $syncService->sync(
        modelType: TempleEvent::class,
        modelId: $event->id,
        collections: [
            'thumbnail' => [],
            'content_media' => [$audioPath, $docPath],
        ],
        folderConfig: $folderConfig,
        actorId: $this->user->id,
        labelPrefix: $event->title,
    );

    expect(TempleMedia::query()->where('path', $thumbPath)->exists())->toBeTrue();
    expect(TempleMedia::query()->where('path', $videoPath)->exists())->toBeTrue();
    expect(TempleModelHasMedia::query()->where('model_type', TempleEvent::class)->where('model_id', $event->id)->count())->toBe(4);

    // Deleting event also preserves all historical records in media_folders, temple_media, and model_has_media
    /** @var TempleEventService $eventService */
    $eventService = app(TempleEventService::class);
    $eventService->delete($event->id);

    expect(TempleMediaFolder::query()->where('slug', 'su-kien-chua')->exists())->toBeTrue();
    expect(TempleMedia::query()->count())->toBe(4);
    expect(TempleModelHasMedia::query()->where('model_type', TempleEvent::class)->where('model_id', $event->id)->count())->toBe(4);
});

test('rich editor upload endpoint stores video and records it in temple_media', function () {
    Storage::fake('public');

    $video = UploadedFile::fake()->create('dharma-talk.mp4', 3400, 'video/mp4');

    $response = $this->postJson(route('admin.rich-editor.upload'), [
        'file' => $video,
        'kind' => 'video',
        'context' => 'temple_event',
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.kind', 'video');

    $storedPath = $response->json('data.path');
    Storage::disk('public')->assertExists($storedPath);
    expect(TempleMedia::query()->where('path', $storedPath)->exists())->toBeTrue();
});
