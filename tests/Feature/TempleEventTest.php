<?php

use App\Models\ActivityLog;
use App\Models\ContentSetting;
use App\Models\TempleEvent;
use App\Models\TempleEventCategory;
use App\Models\TempleTag;
use App\Models\User;
use App\Modules\Admin\Domain\Enums\EventStatus;
use App\Modules\Admin\Domain\Enums\EventType;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->category = TempleEventCategory::create([
        'slug' => 'khoa-tu-phat-giao',
        'event_category_name' => 'Khóa Tu Phật Giáo',
        'description' => 'Mô tả khóa tu',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
});

test('index page lists events successfully', function () {
    TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Khóa Tu Một Ngày An Lạc',
        'slug' => 'khoa-tu-mot-ngay-an-lac',
        'description' => 'Khóa tu an lạc dành cho phật tử',
        'content' => '<p>Nội dung chi tiết khóa tu an lạc</p>',
        'event_type' => 'retreat',
        'location' => 'Chánh điện Chùa Long Khánh',
        'start_date' => now()->addDays(2),
        'end_date' => now()->addDays(3),
        'status' => 'published',
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'trikhach@chualongkhanh.vn',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event.index'));

    $response->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/index')
            ->where('events.data.0.title', 'Khóa Tu Một Ngày An Lạc')
            ->where('events.data.0.location', 'Chánh điện Chùa Long Khánh')
        );
});

test('create page renders successfully without showing audit storage information', function () {
    $response = $this->get(route('admin.temple-event.create'));

    $response->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/create')
            ->missing('item')
            ->has('categories')
            ->has('urls.store')
        );
});

test('store action creates a new event with a database ID and version 1', function () {
    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản PL.2568',
        'description' => 'Mô tả đại lễ Phật đản',
        'content' => '<p>Chương trình chi tiết đại lễ Phật đản</p>',
        'event_type' => 'festival',
        'location' => 'Khuôn viên chùa',
        'start_date' => now()->addDays(5)->toDateTimeString(),
        'end_date' => now()->addDays(6)->toDateTimeString(),
        'requires_approval' => true,
        'requires_registration' => true,
        'max_participants' => 200,
        'status' => 'published',
        'contact_person' => 'Đại Đức Thích Tâm Minh',
        'contact_phone' => '0909888999',
        'contact_email' => 'tamminh@chualongkhanh.vn',
        'content_setting' => [
            'sort_order' => 5,
            'is_public' => true,
            'is_featured' => true,
            'is_breaking' => false,
            'is_repeated' => false,
            'allow_comment' => true,
            'allow_share' => true,
            'notification_method' => 'email',
            'meta_title' => 'Đại Lễ Phật Đản',
            'meta_description' => 'Đại lễ Phật đản tại chùa',
            'meta_keywords' => 'phat dan, le hoi, chua long khanh',
        ],
    ];

    $response = $this->post(route('admin.temple-event.store'), $payload);

    $event = TempleEvent::where('title', 'Đại Lễ Phật Đản PL.2568')->first();

    expect($event)->not->toBeNull();
    expect($event->id)->not->toBeNull();
    expect(Str::isUuid($event->id))->toBeFalse();
    expect($event->version)->toBe(1);
    expect($event->requires_registration)->toBe(true);
    expect($event->max_participants)->toBe(200);

    // Verify content setting was created
    $setting = ContentSetting::where('content_type', TempleEvent::class)
        ->where('content_id', $event->id)
        ->first();

    expect($setting)->not->toBeNull();
    expect($setting->sort_order)->toBe(5);
    expect((bool) $setting->is_featured)->toBeTrue();

    // Verify audit activity log
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', TempleEvent::class)
        ->where('record_id', $event->id)
        ->exists();

    expect($logExists)->toBeTrue();

    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
});

test('store action uses custom slug when provided by user', function () {
    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Lễ Vu Lan Báo Hiếu PL.2568',
        'slug' => 'le-vu-lan-tuy-chinh-2026',
        'description' => 'Mô tả lễ Vu Lan',
        'content' => '<p>Chi tiết lễ Vu Lan</p>',
        'event_type' => 'ceremony',
        'location' => 'Chính điện chùa Long Khánh',
        'start_date' => now()->addDays(10)->toDateTimeString(),
        'end_date' => now()->addDays(11)->toDateTimeString(),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0901234567',
        'contact_email' => 'vulan@chualongkhanh.vn',
    ];

    $response = $this->post(route('admin.temple-event.store'), $payload);

    $event = TempleEvent::where('title', 'Lễ Vu Lan Báo Hiếu PL.2568')->first();

    expect($event)->not->toBeNull();
    expect($event->slug)->toBe('le-vu-lan-tuy-chinh-2026');
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
});

test('update action automatically regenerates slug when title changes without custom slug', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Khóa Tu Mùa Hè 2026',
        'slug' => 'khoa-tu-mua-he-2026',
        'description' => 'Mô tả khóa tu',
        'content' => '<p>Chi tiết khóa tu</p>',
        'event_type' => 'retreat',
        'location' => 'Chùa Long Khánh',
        'start_date' => now()->addDays(20),
        'end_date' => now()->addDays(25),
        'status' => 'published',
        'contact_person' => 'Ban Hướng Dẫn',
        'contact_phone' => '0909999888',
        'contact_email' => 'khoatu@chualongkhanh.vn',
        'version' => 1,
    ]);

    // User updates title to "Khóa Tu Tuổi Trẻ 2026", and leaves slug field empty
    $updatePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Khóa Tu Tuổi Trẻ 2026',
        'slug' => '',
        'description' => 'Mô tả khóa tu tuổi trẻ',
        'content' => '<p>Chi tiết mới</p>',
        'event_type' => 'retreat',
        'location' => 'Chùa Long Khánh',
        'start_date' => now()->addDays(20)->toDateTimeString(),
        'end_date' => now()->addDays(25)->toDateTimeString(),
        'status' => 'published',
        'contact_person' => 'Ban Hướng Dẫn',
        'contact_phone' => '0909999888',
        'contact_email' => 'khoatu@chualongkhanh.vn',
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $updatePayload);

    $event->refresh();

    expect($event->title)->toBe('Khóa Tu Tuổi Trẻ 2026');
    expect($event->slug)->toBe('khoa-tu-tuoi-tre-2026');
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
});

test('update action regenerates slug when title changes even if old slug is passed in form', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản 2026',
        'slug' => 'dai-le-phat-dan-2026',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0901234567',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
    ]);

    // User modifies title to "Đại Lễ Phật Đản Phật Lịch 2570", but slug input still carries old value 'dai-le-phat-dan-2026'
    $updatePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản Phật Lịch 2570',
        'slug' => 'dai-le-phat-dan-2026',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(5)->toDateTimeString(),
        'end_date' => now()->addDays(6)->toDateTimeString(),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0901234567',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $updatePayload);

    $event->refresh();

    expect($event->title)->toBe('Đại Lễ Phật Đản Phật Lịch 2570');
    expect($event->slug)->toBe('dai-le-phat-dan-phat-lich-2570');
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
});

test('store action auto increments sort_order when left empty', function () {
    $existingEvent = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện trước đó',
        'slug' => 'su-kien-truoc-do',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'other',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901111222',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 1,
    ]);

    ContentSetting::create([
        'content_type' => TempleEvent::class,
        'content_id' => $existingEvent->id,
        'status' => 'published',
        'sort_order' => 15,
        'is_public' => true,
        'is_featured' => false,
        'is_breaking' => false,
        'is_repeated' => false,
        'allow_comment' => true,
        'allow_share' => true,
        'allow_download' => false,
        'allow_print' => false,
        'notification_method' => 'none',
        'slug' => 'su-kien-truoc-do-settings',
    ]);

    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện tự tăng thứ tự',
        'description' => 'Mô tả sự kiện mới',
        'content' => '<p>Chi tiết sự kiện mới</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(3)->toDateTimeString(),
        'end_date' => now()->addDays(4)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901111222',
        'contact_email' => 'btc@chualongkhanh.vn',
        'content_setting' => [
            'sort_order' => null,
            'is_public' => true,
            'is_featured' => false,
            'is_breaking' => false,
            'is_repeated' => false,
            'allow_comment' => true,
            'allow_share' => true,
            'notification_method' => 'none',
        ],
    ];

    $response = $this->post(route('admin.temple-event.store'), $payload);

    $newEvent = TempleEvent::where('title', 'Sự kiện tự tăng thứ tự')->first();

    expect($newEvent)->not->toBeNull();

    $newSetting = ContentSetting::where('content_type', TempleEvent::class)
        ->where('content_id', $newEvent->id)
        ->first();

    expect($newSetting)->not->toBeNull();
    expect($newSetting->sort_order)->toBe(16);
});

test('detail page renders event details and displays audit storage information', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Lễ Vu Lan Báo Hiếu',
        'slug' => 'le-vu-lan-bao-hieu',
        'description' => 'Đại lễ Vu Lan',
        'content' => '<p>Ý nghĩa ngày lễ Vu Lan</p>',
        'event_type' => 'festival',
        'location' => 'Đại Hùng Bảo Điện',
        'start_date' => now()->addDays(10),
        'end_date' => now()->addDays(11),
        'status' => 'published',
        'contact_person' => 'Ban Tri Sự',
        'contact_phone' => '0903333444',
        'contact_email' => 'trisu@chualongkhanh.vn',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event.detail', $event->id));

    $response->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/show')
            ->where('item.id', $event->id)
            ->where('item.title', 'Lễ Vu Lan Báo Hiếu')
        );
});

test('update action increments version and persists modifications', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Lễ Cầu An Đầu Năm',
        'slug' => 'le-cau-an-dau-nam',
        'description' => 'Cầu nguyện an lành',
        'content' => '<p>Chương trình cầu an</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa Long Khánh',
        'start_date' => now()->addDays(7),
        'end_date' => now()->addDays(8),
        'status' => 'draft',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0905555666',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
    ]);

    $updatePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Lễ Cầu An Đầu Năm - Đã Cập Nhật',
        'slug' => 'le-cau-an-dau-nam-da-cap-nhat',
        'description' => 'Cập nhật mô tả cầu an',
        'content' => '<p>Nội dung mới chi tiết hơn</p>',
        'event_type' => 'ceremony',
        'location' => 'Khuôn viên chùa Long Khánh',
        'start_date' => now()->addDays(7)->toDateTimeString(),
        'end_date' => now()->addDays(8)->toDateTimeString(),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ Trung Ương',
        'contact_phone' => '0905555666',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $updatePayload);

    $event->refresh();

    expect($event->title)->toBe('Lễ Cầu An Đầu Năm - Đã Cập Nhật');
    expect($event->status)->toBe('published');
    expect($event->version)->toBe(2);

    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
});

test('update action updates content_setting switches and attributes properly', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Thành Đạo',
        'slug' => 'dai-le-phat-thanh-dao',
        'description' => 'Mô tả ban đầu',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa Long Khánh',
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0901234567',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
    ]);

    ContentSetting::create([
        'content_type' => TempleEvent::class,
        'content_id' => $event->id,
        'status' => 'published',
        'sort_order' => 1,
        'is_public' => true,
        'is_featured' => false,
        'is_breaking' => false,
        'is_repeated' => false,
        'allow_comment' => true,
        'allow_share' => true,
        'allow_download' => false,
        'notification_method' => 'none',
        'slug' => 'dai-le-phat-thanh-dao-settings',
    ]);

    // Simulate form submit where user toggles switches:
    // is_public unchecked (omitted or 0), is_featured checked (1), is_breaking checked (1),
    // is_repeated checked (1), allow_comment unchecked (0), allow_share unchecked (0), allow_download checked (1)
    $updatePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Thành Đạo',
        'slug' => 'dai-le-phat-thanh-dao',
        'description' => 'Mô tả ban đầu',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa Long Khánh',
        'start_date' => now()->addDays(5)->toDateTimeString(),
        'end_date' => now()->addDays(6)->toDateTimeString(),
        'status' => 'published',
        'contact_person' => 'Ban Nghi Lễ',
        'contact_phone' => '0901234567',
        'contact_email' => 'nghile@chualongkhanh.vn',
        'version' => 1,
        'content_setting' => [
            'sort_order' => 2,
            'notification_method' => 'email',
            'is_featured' => true,
            'is_breaking' => true,
            'is_repeated' => true,
            'allow_download' => true,
            // is_public, allow_comment, allow_share are omitted by browser when unchecked
        ],
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $updatePayload);

    $response->assertRedirect(route('admin.temple-event.detail', $event->id));

    $setting = ContentSetting::where('content_type', TempleEvent::class)
        ->where('content_id', $event->id)
        ->first();

    expect($setting)->not->toBeNull();
    expect($setting->sort_order)->toBe(2);
    expect($setting->notification_method)->toBe('email');
    expect((bool) $setting->is_public)->toBeFalse();
    expect((bool) $setting->is_featured)->toBeTrue();
    expect((bool) $setting->is_breaking)->toBeTrue();
    expect((bool) $setting->is_repeated)->toBeTrue();
    expect((bool) $setting->allow_comment)->toBeFalse();
    expect((bool) $setting->allow_share)->toBeFalse();
    expect((bool) $setting->allow_download)->toBeTrue();
});

test('update action aborts when version mismatch occurs (optimistic locking)', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Thử Khóa Lạc Quan',
        'slug' => 'su-kien-thu-khoa-lac-quan',
        'description' => 'Mô tả',
        'content' => '<p>Nội dung</p>',
        'event_type' => 'teaching',
        'location' => 'Giảng đường',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 3,
    ]);

    $stalePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Cố Gắng Cập Nhật Với Version Cũ',
        'slug' => 'co-gang-cap-nhat',
        'description' => 'Mô tả mới',
        'content' => '<p>Nội dung mới</p>',
        'event_type' => 'teaching',
        'location' => 'Giảng đường',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 2, // Outdated version
    ];

    $response = $this->from(route('admin.temple-event.detail', $event->id))
        ->put(route('admin.temple-event.update', $event->id), $stalePayload);

    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
    $response->assertSessionHas('type', 'error');
    $response->assertSessionHas('message', trans('admin.messages.concurrency'));

    $event->refresh();
    expect($event->version)->toBe(3);
    expect($event->title)->toBe('Sự Kiện Thử Khóa Lạc Quan');
});

test('confirmDelete page renders delete confirmation view', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Sắp Bị Xóa',
        'slug' => 'su-kien-sap-bi-xoa',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'other',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event.confirmDelete', $event->id));

    $response->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/delete')
            ->where('item.id', $event->id)
            ->where('item.title', $event->title)
            ->has('urls.delete')
        );
});

test('destroy action soft deletes the event successfully', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Bị Xóa',
        'slug' => 'su-kien-bi-xoa',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'other',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.temple-event.delete', $event->id));

    $response->assertRedirect(route('admin.temple-event.index'));

    expect(TempleEvent::find($event->id))->toBeNull();
    expect(TempleEvent::withTrashed()->find($event->id))->not->toBeNull();
});

test('store action handles thumbnail and banner upload successfully', function () {
    Storage::fake('public');

    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện có hình ảnh đại diện và banner',
        'description' => 'Mô tả sự kiện có ảnh',
        'content' => '<p>Nội dung sự kiện có ảnh</p>',
        'event_type' => 'ceremony',
        'location' => 'Chánh điện',
        'start_date' => now()->addDays(5)->toDateTimeString(),
        'end_date' => now()->addDays(6)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 600, 600),
        'banner' => UploadedFile::fake()->image('banner.jpg', 1200, 400),
    ];

    $response = $this->post(route('admin.temple-event.store'), $payload);

    $event = TempleEvent::where('title', 'Sự kiện có hình ảnh đại diện và banner')->first();

    expect($event)->not->toBeNull();
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));
    expect($event->thumbnail)->not->toBeNull();
    expect($event->banner)->not->toBeNull();
    $datePath = now()->format('Y/m/d');
    expect($event->thumbnail)->toStartWith("storage/{$datePath}/");
    expect($event->banner)->toStartWith("storage/{$datePath}/");

    $thumbDiskPath = str_replace('storage/', '', $event->thumbnail);
    $bannerDiskPath = str_replace('storage/', '', $event->banner);

    expect(Storage::disk('public')->exists($thumbDiskPath))->toBeTrue();
    expect(Storage::disk('public')->exists($bannerDiskPath))->toBeTrue();
});

test('update action handles replacing and removing thumbnail and banner', function () {
    $disk = Storage::fake('public');

    $disk->put('temple-events/initial_thumb.jpg', 'fake-thumbnail');
    $disk->put('temple-events/initial_banner.jpg', 'fake-banner');

    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Cần Thay Ảnh',
        'slug' => 'su-kien-can-thay-anh',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'festival',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => 'storage/temple-events/initial_thumb.jpg',
        'banner' => 'storage/temple-events/initial_banner.jpg',
        'version' => 1,
    ]);

    // Test replacing thumbnail
    $newThumb = UploadedFile::fake()->image('new_thumb.png', 500, 500);
    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Cần Thay Ảnh',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'festival',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => $newThumb,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $payload);
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));

    $event->refresh();
    expect($disk->exists('temple-events/initial_thumb.jpg'))->toBeFalse();
    expect($event->thumbnail)->not->toBe('storage/temple-events/initial_thumb.jpg');
    expect($disk->exists(str_replace('storage/', '', $event->thumbnail)))->toBeTrue();

    // Test removing thumbnail
    $removePayload = [
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Cần Thay Ảnh',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'festival',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'remove_thumbnail' => true,
        'version' => 2,
    ];

    $response2 = $this->put(route('admin.temple-event.update', $event->id), $removePayload);
    $response2->assertRedirect(route('admin.temple-event.detail', $event->id));

    $event->refresh();
    expect($event->thumbnail)->toBeNull();
});

test('update action preserves existing thumbnail and banner when modifying unrelated fields', function () {
    $disk = Storage::fake('public');

    $disk->put('temple-events/keep_thumb.jpg', 'content-thumb');
    $disk->put('temple-events/keep_banner.jpg', 'content-banner');

    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Tiêu đề ban đầu',
        'slug' => 'tieu-de-ban-dau',
        'description' => 'Mô tả ban đầu',
        'content' => '<p>Nội dung ban đầu</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => 'storage/temple-events/keep_thumb.jpg',
        'banner' => 'storage/temple-events/keep_banner.jpg',
        'version' => 1,
    ]);

    // Update only title and description (without sending thumbnail, banner, or remove flags)
    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Tiêu đề đã được cập nhật mới',
        'description' => 'Mô tả mới đã thay đổi',
        'content' => '<p>Nội dung ban đầu</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $payload);
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));

    $event->refresh();
    expect($event->title)->toBe('Tiêu đề đã được cập nhật mới');
    expect($event->thumbnail)->toBe('storage/temple-events/keep_thumb.jpg');
    expect($event->banner)->toBe('storage/temple-events/keep_banner.jpg');
    expect($disk->exists('temple-events/keep_thumb.jpg'))->toBeTrue();
    expect($disk->exists('temple-events/keep_banner.jpg'))->toBeTrue();
});

test('update action compares with existing image and keeps same image without deleting or creating duplicate', function () {
    $disk = Storage::fake('public');

    $sameUploadedFile = UploadedFile::fake()->image('same_thumb.jpg', 400, 400);
    $content = file_get_contents($sameUploadedFile->getRealPath());
    $disk->put('temple-events/same_thumb.jpg', $content);

    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện kiểm tra ảnh giống nhau',
        'slug' => 'su-kien-kiem-tra-anh-giong-nhau',
        'description' => 'Mô tả',
        'content' => '<p>Nội dung</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => 'storage/temple-events/same_thumb.jpg',
        'version' => 1,
    ]);

    $payload = [
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện đã sửa thông tin khác',
        'description' => 'Mô tả mới',
        'content' => '<p>Nội dung</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => 'draft',
        'contact_person' => 'Ban Tổ Chức',
        'contact_phone' => '0901234567',
        'contact_email' => 'btc@chualongkhanh.vn',
        'thumbnail' => $sameUploadedFile,
        'version' => 1,
    ];

    $response = $this->put(route('admin.temple-event.update', $event->id), $payload);
    $response->assertRedirect(route('admin.temple-event.detail', $event->id));

    $event->refresh();
    expect($event->thumbnail)->toBe('storage/temple-events/same_thumb.jpg');
    expect($disk->exists('temple-events/same_thumb.jpg'))->toBeTrue();
});

test('event form renders preference reference modal with category details', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Khóa Tu An Lạc Tham Chiếu',
        'slug' => 'khoa-tu-an-lac-tham-chieu',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'retreat',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'published',
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'trikhach@chualongkhanh.vn',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.temple-event.detail', $event->id));

    $response->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/show')
            ->where('categories.0.event_category_name', 'Khóa Tu Phật Giáo')
        );
});

test('category select in event form includes hidden categories as inactive', function () {
    $hiddenCategory = TempleEventCategory::create([
        'event_category_name' => 'Danh Mục Đã Bị Ẩn',
        'slug' => 'danh-muc-da-bi-an',
        'is_active' => false,
        'display_order' => 99,
        'version' => 1,
    ]);

    $responseCreate = $this->get(route('admin.temple-event.create'));
    $responseCreate->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/create')
            ->has('categories', 2)
            ->where('categories.0.id', $hiddenCategory->id)
            ->where('categories.0.is_active', false)
        );

    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Sự Kiện Kiểm Tra Danh Mục',
        'slug' => 'su-kien-kiem-tra-danh-muc',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'ceremony',
        'location' => 'Chùa',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'status' => 'published',
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'trikhach@chualongkhanh.vn',
        'version' => 1,
    ]);

    $responseEdit = $this->get(route('admin.temple-event.detail', $event->id));
    $responseEdit->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('admin/temple-event/show')
            ->has('categories', 2)
            ->where('categories.0.id', $hiddenCategory->id)
            ->where('categories.0.is_active', false)
        );
});

test('index datatable search filters across all table columns', function () {
    $creator = User::factory()->create([
        'username' => 'eventcreator',
        'email' => 'eventcreator@example.com',
    ]);

    $updater = User::factory()->create([
        'username' => 'eventupdater',
        'email' => 'eventupdater@example.com',
    ]);

    $catSpecial = TempleEventCategory::create([
        'event_category_name' => 'Chuyên Đề Đặc Biệt',
        'slug' => 'chuyen-de-dac-biet',
        'is_active' => true,
        'display_order' => 99,
        'version' => 1,
    ]);

    $event1 = TempleEvent::create([
        'event_category_id' => $catSpecial->id,
        'title' => 'Đại Lễ Phật Đản Đặc Biệt',
        'slug' => 'dai-le-phat-dan-dac-biet',
        'description' => 'Mô tả đại lễ vô cùng trang nghiêm',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'festival',
        'location' => 'Quảng Trường Bồ Đề',
        'start_date' => Carbon::parse('2026-05-15 08:30:00'),
        'end_date' => Carbon::parse('2026-05-16 17:00:00'),
        'status' => 'published',
        'contact_person' => 'Ban Tri Sự',
        'view_count' => 777,
        'created_by' => $creator->id,
        'updated_by' => $updater->id,
        'version' => 1,
    ]);
    $event1->created_at = Carbon::parse('2026-04-10 10:00:00');
    $event1->saveQuietly();

    $event2 = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Khóa Tu Tuổi Trẻ An Lạc',
        'slug' => 'khoa-tu-tuoi-tre-an-lac',
        'description' => 'Khóa tu cuối tuần',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'retreat',
        'location' => 'Thiền Đường Trúc Lâm',
        'start_date' => Carbon::parse('2026-09-01 07:00:00'),
        'end_date' => Carbon::parse('2026-09-02 18:00:00'),
        'status' => 'draft',
        'contact_person' => 'Ban Giáo Thọ',
        'view_count' => 123,
        'version' => 1,
    ]);

    // 1. Search by primary ID
    $this->get(route('admin.temple-event.index', ['search' => (string) $event1->id]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
        );

    // 2. Search by title
    $this->get(route('admin.temple-event.index', ['search' => 'Phật Đản Đặc Biệt']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 3. Search by category ID / category name
    $this->get(route('admin.temple-event.index', ['search' => (string) $catSpecial->id]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
        );

    $this->get(route('admin.temple-event.index', ['search' => 'Chuyên Đề Đặc Biệt']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 4. Search by location
    $this->get(route('admin.temple-event.index', ['search' => 'Quảng Trường Bồ Đề']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 5. Search by status (localized display label & raw status)
    $this->get(route('admin.temple-event.index', ['search' => EventStatus::PUBLISHED->label()]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    $this->get(route('admin.temple-event.index', ['search' => EventStatus::DRAFT->label()]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event2->id)
            ->has('events.data', 1)
        );

    // 6. Search by creator username
    $this->get(route('admin.temple-event.index', ['search' => 'eventcreator']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 7. Search by updater username
    $this->get(route('admin.temple-event.index', ['search' => 'eventupdater']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 8. Search by date (15/05/2026 for start_date)
    $this->get(route('admin.temple-event.index', ['search' => '15/05/2026']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );

    // 9. Search by view_count
    $this->get(route('admin.temple-event.index', ['search' => '777']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event1->id)
            ->has('events.data', 1)
        );
});

test('index datatable returns structured json response when requested via ajax or json', function () {
    $event = TempleEvent::create([
        'event_category_id' => $this->category->id,
        'title' => 'Đại Lễ Phật Đản JSON',
        'slug' => 'dai-le-phat-dan-json',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'event_type' => 'festival',
        'location' => 'Khuôn viên chùa',
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
        'status' => 'published',
        'contact_person' => 'Ban Tri Sự',
        'view_count' => 500,
        'version' => 1,
    ]);

    // Request via JSON
    $response = $this->getJson(route('admin.temple-event.index', ['per_page' => 10]));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'slug',
                    'location',
                    'start_date',
                    'start_date_formatted',
                    'end_date',
                    'end_date_formatted',
                    'status',
                    'status_label',
                    'status_badge',
                    'event_type',
                    'event_type_label',
                    'view_count',
                    'created_name',
                    'updated_name',
                    'category_name',
                    'category_id',
                    'detail_url',
                    'delete_url',
                ],
            ],
            'meta' => [
                'current_page',
                'per_page',
                'total',
                'last_page',
                'from',
                'to',
            ],
            'recordsTotal',
            'recordsFiltered',
        ]);

    expect($response->json('data.0.id'))->toBe($event->id);
    expect($response->json('data.0.status_label'))->toBe(EventStatus::PUBLISHED->label());
    expect($response->json('data.0.status_badge'))->toBe(EventStatus::PUBLISHED->badge());
    expect($response->json('data.0.event_type_label'))->toBe(EventType::Festival->label());
    expect($response->json('data.0.detail_url'))->toBe(route('admin.temple-event.detail', $event->id));

    // Test search via JSON
    $searchResponse = $this->getJson(route('admin.temple-event.index', ['search' => (string) $event->id]));
    $searchResponse->assertOk();
    expect($searchResponse->json('recordsFiltered'))->toBe(1);

    // Test search with non-matching query
    $emptyResponse = $this->getJson(route('admin.temple-event.index', ['search' => 'NON-EXISTING-CODE-XYZ']));
    $emptyResponse->assertOk();
    expect($emptyResponse->json('recordsFiltered'))->toBe(0);
});

test('seo meta_slug and canonical_url are persisted on create and update and og_image column is dropped', function () {
    expect(Schema::hasColumn('content_settings', 'og_image'))->toBeFalse();

    $this->post(route('admin.temple-event.store'), [
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện kiểm tra SEO Slug và Canonical',
        'description' => 'Mô tả kiểm tra SEO',
        'content' => '<p>Nội dung kiểm tra SEO</p>',
        'event_type' => EventType::Ceremony->value,
        'location' => 'Chánh điện',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'seo@temple.test',
        'meta_title' => 'SEO Title Ban Đầu',
        'meta_slug' => 'duong-dan-seo-ban-dau',
        'meta_description' => 'SEO Desc Ban Đầu',
        'meta_keywords' => ['phat giao', 'su kien'],
        'canonical_url' => 'https://example.test/su-kien/duong-dan-seo-ban-dau',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $event = TempleEvent::query()->latest('id')->firstOrFail();
    $setting = ContentSetting::query()
        ->where('content_type', TempleEvent::class)
        ->where('content_id', $event->id)
        ->firstOrFail();

    expect($setting->slug)->toBe('duong-dan-seo-ban-dau');
    expect($setting->canonical_url)->toBe('https://example.test/su-kien/duong-dan-seo-ban-dau');

    $this->put(route('admin.temple-event.update', $event->id), [
        'event_category_id' => $this->category->id,
        'title' => 'Sự kiện kiểm tra SEO Slug và Canonical',
        'description' => 'Mô tả kiểm tra SEO',
        'content' => '<p>Nội dung kiểm tra SEO</p>',
        'event_type' => EventType::Ceremony->value,
        'location' => 'Chánh điện',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'seo@temple.test',
        'meta_title' => 'SEO Title Mới',
        'meta_slug' => 'duong-dan-seo-moi',
        'meta_description' => 'SEO Desc Mới',
        'meta_keywords' => ['phat giao'],
        'canonical_url' => 'https://example.test/su-kien/duong-dan-seo-moi',
        'version' => $event->version,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $setting->refresh();
    expect($setting->slug)->toBe('duong-dan-seo-moi');
    expect($setting->canonical_url)->toBe('https://example.test/su-kien/duong-dan-seo-moi');

    $this->get(route('admin.temple-event.detail', $event->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('item.meta_slug', 'duong-dan-seo-moi')
            ->where('item.canonical_url', 'https://example.test/su-kien/duong-dan-seo-moi')
        );
});

test('temple event syncs tags through temple_tags and taggables across create update and search', function () {
    $existingTag = TempleTag::create([
        'name' => 'Phật Đản',
        'slug' => 'phat-dan',
        'created_by' => $this->user->id,
        'updated_by' => $this->user->id,
    ]);

    $this->get(route('admin.temple-event.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('availableTags', 1)
            ->where('availableTags.0.name', 'Phật Đản')
        );

    $this->post(route('admin.temple-event.store'), [
        'event_category_id' => $this->category->id,
        'title' => 'Đại lễ gắn thẻ tag chuẩn',
        'description' => 'Mô tả sự kiện có tag',
        'content' => '<p>Nội dung sự kiện có tag</p>',
        'event_type' => EventType::BuddhaBirthday->value,
        'location' => 'Chánh điện',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'tags@temple.test',
        'tags' => [$existingTag->name, 'Vu Lan'],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $event = TempleEvent::query()->latest('id')->firstOrFail();
    $event->load('tags');

    expect($event->tags->pluck('name')->sort()->values()->all())->toBe(['Phật Đản', 'Vu Lan']);
    expect(TempleTag::query()->where('name', 'Vu Lan')->exists())->toBeTrue();

    // Search by tag name on index
    $this->get(route('admin.temple-event.index', ['search' => 'Vu Lan']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('events.data.0.id', $event->id)
            ->has('events.data', 1)
        );

    // Update tags: replace with single new tag
    $this->put(route('admin.temple-event.update', $event->id), [
        'event_category_id' => $this->category->id,
        'title' => 'Đại lễ gắn thẻ tag chuẩn',
        'description' => 'Mô tả sự kiện có tag',
        'content' => '<p>Nội dung sự kiện có tag</p>',
        'event_type' => EventType::BuddhaBirthday->value,
        'location' => 'Chánh điện',
        'start_date' => now()->addDays(1)->toDateTimeString(),
        'end_date' => now()->addDays(2)->toDateTimeString(),
        'status' => EventStatus::PUBLISHED->value,
        'contact_person' => 'Ban Tri Khách',
        'contact_phone' => '0901234567',
        'contact_email' => 'tags@temple.test',
        'tags' => ['Thiền Tập'],
        'version' => $event->version,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $event->refresh()->load('tags');
    expect($event->tags->pluck('name')->all())->toBe(['Thiền Tập']);

    $this->get(route('admin.temple-event.detail', $event->id))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('item.tag_names', ['Thiền Tập'])
        );
});
