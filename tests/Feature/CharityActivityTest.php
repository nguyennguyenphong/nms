<?php

use App\Models\ActivityLog;
use App\Models\CharityActivity;
use App\Models\ContentSetting;
use App\Models\DonationFund;
use App\Models\TempleMedia;
use App\Models\TempleModelHasMedia;
use App\Models\TempleTag;
use App\Models\User;
use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->fund = DonationFund::create([
        'fund_name' => 'Quỹ Hoạt Động Thiện Nguyện',
        'description' => 'Mô tả quỹ thiện nguyện',
        'goal_amount' => 500000000.00,
        'raised_amount' => 100000000.00,
        'is_active' => true,
        'display_order' => 1,
    ]);
});

test('index page lists charity activities successfully', function () {
    CharityActivity::create([
        'title' => 'Chương trình phát quà từ thiện Vu Lan',
        'slug' => 'chuong-trinh-phat-qua-tu-thien-vu-lan',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả chương trình phát quà Vu Lan',
        'content' => 'Nội dung chi tiết chương trình phát quà...',
        'status' => 'ongoing',
        'target_amount' => 50000000,
        'version' => 1,
    ]);

    $response = $this->get(route('admin.charity-activity.index'));

    $response->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/index')
            ->where('activities.data.0.title', 'Chương trình phát quà từ thiện Vu Lan')
            ->where('totalActivities', 1)
            ->where('totalActive', 1)
        );
});

test('create page displays successfully', function () {
    $response = $this->get(route('admin.charity-activity.create'));

    $response->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/create')
            ->has('funds')
            ->has('activityTypes')
            ->has('activityStatuses')
            ->has('urls.store')
        );
});

test('store action creates a new charity activity and redirects to edit page', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'type' => 'disaster_relief',
        'title' => 'Cứu trợ đồng bào lũ lụt miền Trung',
        'description' => 'Mô tả ngắn hoạt động cứu trợ lũ lụt',
        'content' => '<p>Chi tiết kế hoạch cứu trợ lũ lụt...</p>',
        'target_amount' => 100000000,
        'status' => 'planned',
        'tags' => ['Cứu trợ', 'Bão lũ'],
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);

    $activity = CharityActivity::where('title', 'Cứu trợ đồng bào lũ lụt miền Trung')->first();

    expect($activity)->not->toBeNull();
    expect($activity->id)->not->toBeNull();
    expect($activity->slug)->not->toBeNull();
    expect($activity->type)->toBe('disaster_relief');
    expect($activity->version)->toBe(1);
    expect($activity->tags()->count())->toBe(2);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'success');

    // Verify activity log recorded create
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', CharityActivity::class)
        ->where('record_id', $activity->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action respects a custom slug and assigns a database ID', function () {
    $payload = [
        'slug' => 'custom-cuu-tro-2026',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'title' => 'Chương trình tùy chỉnh mã',
        'description' => 'Mô tả chương trình với mã tự chọn',
        'content' => '<p>Nội dung chi tiết chương trình...</p>',
        'target_amount' => 20000000,
        'status' => 'planned',
        'tags' => ['Giáo dục'],
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);

    $activity = CharityActivity::where('title', 'Chương trình tùy chỉnh mã')->first();

    expect($activity)->not->toBeNull();
    expect($activity->id)->toBeGreaterThan(0);
    expect($activity->slug)->toBe('custom-cuu-tro-2026');
    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
});

test('edit page displays existing charity activity', function () {
    $activity = CharityActivity::create([
        'title' => 'Xây cầu giao thông nông thôn',
        'slug' => 'xay-cau-giao-thong-nong-thon',
        'fund_id' => $this->fund->id,
        'type' => 'construction',
        'start_date' => '2026-09-01',
        'end_date' => '2026-12-31',
        'address' => 'Ấn Độ, Cà Mau',
        'description' => 'Mô tả dự án xây cầu',
        'content' => 'Nội dung chi tiết xây cầu...',
        'status' => 'planned',
        'version' => 1,
    ]);

    $tag = TempleTag::create(['name' => 'Xây dựng', 'id' => 'TAG-XD', 'slug' => 'xay-dung']);
    $activity->tags()->attach($tag->id);

    $response = $this->get(route('admin.charity-activity.detail', $activity->id));

    $response->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/show')
            ->where('item.title', 'Xây cầu giao thông nông thôn')
            ->where('item.start_date', '2026-09-01')
            ->where('item.end_date', '2026-12-31')
            ->where('item.address', 'Ấn Độ, Cà Mau')
            ->where('item.type', 'construction')
            ->where('item.version', 1)
            ->where('item.tags.0.name', 'Xây dựng')
        );
});

test('update action updates charity activity and increments version', function () {
    $activity = CharityActivity::create([
        'title' => 'Hỗ trợ viện dưỡng lão',
        'slug' => 'ho-tro-vien-duong-lao',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả ban đầu',
        'content' => 'Nội dung ban đầu',
        'status' => 'planned',
        'version' => 1,
    ]);

    $payload = [
        'version' => 1,
        'fund_id' => $this->fund->id,
        'type' => 'healthcare',
        'tags' => ['Viện dưỡng lão'],
        'title' => 'Hỗ trợ viện dưỡng lão và trung tâm bảo trợ',
        'description' => 'Mô tả đã cập nhật',
        'content' => 'Nội dung đã cập nhật',
        'status' => 'ongoing',
        'target_amount' => 80000000,
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'success');

    $activity->refresh();
    expect($activity->title)->toBe('Hỗ trợ viện dưỡng lão và trung tâm bảo trợ');
    expect($activity->type)->toBe('healthcare');
    expect($activity->tags()->first()->name)->toBe('Viện dưỡng lão');
    expect($activity->status)->toBe('ongoing');
    expect($activity->version)->toBe(2);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', CharityActivity::class)
        ->where('record_id', $activity->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action fails with optimistic locking error when version is stale', function () {
    $activity = CharityActivity::create([
        'title' => 'Bếp ăn từ thiện bệnh viện',
        'slug' => 'bep-an-tu-thien-benh-vien',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả bếp ăn',
        'content' => 'Nội dung bếp ăn',
        'status' => 'ongoing',
        'version' => 3,
    ]);

    $payload = [
        'version' => 1, // Stale version
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'tags' => ['Bếp ăn'],
        'title' => 'Tiêu đề sửa đổi khi có conflict',
        'description' => 'Mô tả sửa đổi',
        'content' => 'Nội dung sửa đổi',
        'status' => 'completed',
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');

    $activity->refresh();
    expect($activity->title)->toBe('Bếp ăn từ thiện bệnh viện');
    expect($activity->version)->toBe(3);
});

test('update action returns info toast when no fields are modified', function () {
    $activity = CharityActivity::create([
        'title' => 'Trao học bổng cho học sinh nghèo',
        'slug' => 'trao-hoc-bong-cho-hoc-sinh-ngheo',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'description' => 'Mô tả học bổng',
        'content' => 'Nội dung học bổng',
        'status' => 'planned',
        'version' => 1,
    ]);

    $tag = TempleTag::create(['name' => 'Học bổng', 'id' => 'TAG-HB', 'slug' => 'hoc-bong']);
    $activity->tags()->attach($tag->id);

    $payload = [
        'version' => 1,
        'slug' => 'trao-hoc-bong-cho-hoc-sinh-ngheo',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'tags' => [$tag->id],
        'title' => 'Trao học bổng cho học sinh nghèo',
        'description' => 'Mô tả học bổng',
        'content' => 'Nội dung học bổng',
        'status' => 'planned',
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'info');

    $activity->refresh();
    expect($activity->version)->toBe(1);
});

test('update action returns info toast when full form fields including dates and content setting are unmodified', function () {
    $activity = CharityActivity::create([
        'title' => 'Trao học bổng toàn diện',
        'slug' => 'trao-hoc-bong-toan-dien',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'description' => "Mô tả dòng 1\r\nDòng 2",
        'content' => '<p>Nội dung chi tiết</p>',
        'start_date' => '2026-10-01',
        'end_date' => '2026-10-31',
        'target_amount' => 50000000.00,
        'address' => 'Chùa Long Khánh',
        'status' => 'ongoing',
        'version' => 1,
    ]);

    $tag = TempleTag::create(['name' => 'Toàn diện', 'id' => 'TAG-TD', 'slug' => 'toan-dien']);
    $activity->tags()->attach($tag->id);

    ContentSetting::create([
        'content_type' => CharityActivity::class,
        'content_id' => $activity->id,
        'status' => 'published',
        'sort_order' => 2,
        'is_public' => true,
        'is_featured' => false,
        'is_breaking' => false,
        'is_repeated' => false,
        'allow_comment' => true,
        'allow_share' => true,
        'allow_download' => false,
        'allow_print' => false,
        'notification_method' => 'none',
        'slug' => 'trao-hoc-bong-toan-dien-settings',
        'meta_title' => 'SEO Title',
        'meta_description' => 'SEO Desc',
        'meta_keywords' => 'keyword',
    ]);

    // Simulate standard browser form submission with CRLF newlines and all sections
    $payload = [
        'version' => 1,
        'slug' => 'trao-hoc-bong-toan-dien',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'tags' => [$tag->id],
        'title' => 'Trao học bổng toàn diện',
        'description' => "Mô tả dòng 1\nDòng 2",
        'content' => '<p>Nội dung chi tiết</p>',
        'start_date' => '2026-10-01',
        'end_date' => '2026-10-31',
        'target_amount' => '50000000',
        'address' => 'Chùa Long Khánh',
        'status' => 'ongoing',
        'content_setting' => [
            'sort_order' => 2,
            'notification_method' => 'none',
            'is_public' => true,
            'allow_comment' => true,
            'allow_share' => true,
            'meta_title' => 'SEO Title',
            'meta_description' => 'SEO Desc',
            'meta_keywords' => 'keyword',
        ],
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));

    $activity->refresh();
    expect($activity->version)->toBe(1);
});

test('confirmDelete page displays confirmation view', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động cần xóa',
        'slug' => 'hoat-dong-can-xoa',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $response = $this->get(route('admin.charity-activity.confirmDelete', $activity->id));

    $response->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/delete')
            ->where('item.title', 'Hoạt động cần xóa')
            ->has('urls.delete')
        );
});

test('delete action soft deletes charity activity and records activity log', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động xóa mềm',
        'slug' => 'hoat-dong-xoa-mem',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.charity-activity.delete', $activity->id));

    $response->assertRedirect(route('admin.charity-activity.index'));
    $response->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('charity_activities', [
    ]);

    // Verify activity log recorded delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', CharityActivity::class)
        ->where('record_id', $activity->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action handles thumbnail and banner upload successfully', function () {
    Storage::fake('public');

    $payload = [
        'fund_id' => $this->fund->id,
        'type' => 'disaster_relief',
        'tags' => ['Hình ảnh'],
        'title' => 'Chương trình cứu trợ với hình ảnh',
        'description' => 'Mô tả chương trình có ảnh thumbnail và banner',
        'content' => '<p>Nội dung chi tiết...</p>',
        'target_amount' => 50000000,
        'status' => 'planned',
        'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 400, 400),
        'banner' => UploadedFile::fake()->image('banner.jpg', 1200, 400),
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);

    $activity = CharityActivity::where('title', 'Chương trình cứu trợ với hình ảnh')->first();

    expect($activity)->not->toBeNull();
    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    expect($activity->thumbnail)->not->toBeNull();
    expect($activity->banner)->not->toBeNull();
    $expectedDatePrefix = 'storage/'.now()->format('Y/m/d').'/';
    expect($activity->thumbnail)->toStartWith($expectedDatePrefix);
    expect($activity->banner)->toStartWith($expectedDatePrefix);

    $thumbDiskPath = str_replace('storage/', '', $activity->thumbnail);
    $bannerDiskPath = str_replace('storage/', '', $activity->banner);

    expect(Storage::disk('public')->exists($thumbDiskPath))->toBeTrue();
    expect(Storage::disk('public')->exists($bannerDiskPath))->toBeTrue();
});

test('update action retains original file path when uploading identical image file with matching md5 hash', function () {
    Storage::fake('public');
    $disk = Storage::disk('public');

    $tempFile = UploadedFile::fake()->image('identical.jpg', 200, 200);
    $disk->put('charity-activities/same_thumb.jpg', file_get_contents($tempFile->getRealPath()));

    $sameUploadedFile = UploadedFile::fake()->image('identical.jpg', 200, 200);
    file_put_contents($sameUploadedFile->getRealPath(), $disk->get('charity-activities/same_thumb.jpg'));

    $activity = CharityActivity::create([
        'title' => 'Hoạt động kiểm tra MD5',
        'slug' => 'hoat-dong-kiem-tra-md5',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả ban đầu',
        'content' => '<p>Nội dung</p>',
        'status' => 'planned',
        'thumbnail' => 'storage/charity-activities/same_thumb.jpg',
        'version' => 1,
    ]);

    $payload = [
        'title' => 'Hoạt động đã sửa tiêu đề mới',
        'type' => 'difficult_circumstances',
        'tags' => ['Thiện nguyện'],
        'content' => '<p>Nội dung mới</p>',
        'status' => 'planned',
        'thumbnail' => $sameUploadedFile,
        'version' => 1,
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);
    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));

    $activity->refresh();
    expect($activity->thumbnail)->toBe('storage/charity-activities/same_thumb.jpg');
    expect($disk->exists('charity-activities/same_thumb.jpg'))->toBeTrue();
});

test('update status action updates status, increments version, and records activity log', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động đổi trạng thái',
        'slug' => 'hoat-dong-doi-trang-thai',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $payload = [
        'status' => 'ongoing',
        'version' => 1,
    ];

    $response = $this->post(route('admin.charity-activity.status', $activity->id), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'success');

    $activity->refresh();
    expect($activity->status)->toBe('ongoing');
    expect($activity->version)->toBe(2);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', CharityActivity::class)
        ->where('record_id', $activity->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update status action fails with optimistic locking error when version is stale', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động conflict status',
        'slug' => 'hoat-dong-conflict-status',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 3,
    ]);

    $payload = [
        'status' => 'completed',
        'version' => 1, // Stale version
    ];

    $response = $this->post(route('admin.charity-activity.status', $activity->id), $payload);

    $response->assertRedirect();
    $response->assertSessionHas('type', 'error');

    $activity->refresh();
    expect($activity->status)->toBe('planned');
    expect($activity->version)->toBe(3);
});

test('store action creates content_setting and binds properly on edit page', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'tags' => ['Thiện nguyện'],
        'title' => 'Chương trình từ thiện kết hợp Content Setting',
        'description' => 'Mô tả chương trình',
        'content' => 'Nội dung chi tiết chương trình...',
        'status' => 'ongoing',
        'content_setting' => [
            'sort_order' => 7,
            'notification_method' => 'email',
            'is_public' => true,
            'is_featured' => true,
            'is_breaking' => true,
            'is_repeated' => false,
            'allow_comment' => true,
            'allow_share' => true,
            'allow_download' => false,
            'meta_title' => 'Tiêu đề SEO Hoạt Động Thiện Nguyện',
            'meta_description' => 'Mô tả SEO chi tiết về chương trình',
            'meta_keywords' => 'tu thien, phat qua, chua long khanh',
        ],
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);

    $activity = CharityActivity::where('title', 'Chương trình từ thiện kết hợp Content Setting')->first();
    expect($activity)->not->toBeNull();
    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));

    // Verify content_settings row created
    $setting = ContentSetting::where('content_type', CharityActivity::class)
        ->where('content_id', $activity->id)
        ->first();

    expect($setting)->not->toBeNull();
    expect($setting->sort_order)->toBe(7);
    expect($setting->notification_method)->toBe('email');
    expect($setting->is_featured)->toBeTrue();
    expect($setting->is_breaking)->toBeTrue();
    expect($setting->allow_download)->toBeFalse();
    expect($setting->meta_title)->toBe('Tiêu đề SEO Hoạt Động Thiện Nguyện');
    expect($setting->meta_keywords)->toBe('tu thien, phat qua, chua long khanh');

    // Verify polymorphic relation
    expect($activity->contentSetting)->not->toBeNull();
    expect($activity->contentSetting->id)->toBe($setting->id);

    // Verify edit page binds content setting values
    $editResponse = $this->get(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $editResponse->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/show')
            ->where('item.meta_title', 'Tiêu đề SEO Hoạt Động Thiện Nguyện')
            ->where('item.meta_description', 'Mô tả SEO chi tiết về chương trình')
            ->where('item.content_setting.sort_order', 7)
        );
});

test('update action updates content_setting and detects changes', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động cập nhật setting',
        'slug' => 'hoat-dong-cap-nhat-setting',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    ContentSetting::create([
        'content_type' => CharityActivity::class,
        'content_id' => $activity->id,
        'status' => 'draft',
        'sort_order' => 1,
        'is_public' => true,
        'is_featured' => false,
        'is_breaking' => false,
        'is_repeated' => false,
        'allow_comment' => true,
        'allow_share' => true,
        'allow_download' => false,
        'allow_print' => false,
        'notification_method' => 'none',
        'slug' => 'hoat-dong-cap-nhat-setting-settings',
        'meta_title' => 'Cũ',
        'meta_description' => 'Cũ desc',
        'meta_keywords' => 'cu',
    ]);

    $updatePayload = [
        'title' => 'Hoạt động cập nhật setting',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
        'type' => 'difficult_circumstances',
        'tags' => ['Setting mới'],
        'content_setting' => [
            'sort_order' => 99,
            'notification_method' => 'sms',
            'is_public' => true,
            'is_featured' => true,
            'is_breaking' => false,
            'is_repeated' => true,
            'allow_comment' => false,
            'allow_share' => true,
            'allow_download' => true,
            'meta_title' => 'Mới Title',
            'meta_description' => 'Mới Desc',
            'meta_keywords' => 'moi keywords',
        ],
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $updatePayload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'success');

    $activity->refresh();
    expect($activity->version)->toBe(2);

    $setting = ContentSetting::where('content_type', CharityActivity::class)
        ->where('content_id', $activity->id)
        ->first();

    expect($setting->sort_order)->toBe(99);
    expect($setting->notification_method)->toBe('sms');
    expect($setting->is_featured)->toBeTrue();
    expect($setting->is_repeated)->toBeTrue();
    expect($setting->allow_comment)->toBeFalse();
    expect($setting->allow_download)->toBeTrue();
    expect($setting->meta_title)->toBe('Mới Title');
});

test('update action detects no changes when identical content_setting is submitted', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động không đổi setting',
        'slug' => 'hoat-dong-khong-doi-setting',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $tag = TempleTag::create(['name' => 'Không đổi', 'id' => 'TAG-NOCHANGE', 'slug' => 'khong-doi']);
    $activity->tags()->attach($tag->id);

    ContentSetting::create([
        'content_type' => CharityActivity::class,
        'content_id' => $activity->id,
        'status' => 'draft',
        'sort_order' => 5,
        'is_public' => true,
        'is_featured' => true,
        'is_breaking' => false,
        'is_repeated' => false,
        'allow_comment' => true,
        'allow_share' => true,
        'allow_download' => false,
        'allow_print' => false,
        'notification_method' => 'email',
        'slug' => 'hoat-dong-khong-doi-setting-settings',
        'meta_title' => 'Không đổi',
        'meta_description' => 'Không đổi desc',
        'meta_keywords' => 'khong,doi',
    ]);

    $payload = [
        'fund_id' => $this->fund->id,
        'title' => 'Hoạt động không đổi setting',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
        'type' => 'difficult_circumstances',
        'tags' => [$tag->id],
        'content_setting' => [
            'sort_order' => 5,
            'notification_method' => 'email',
            'is_public' => true,
            'is_featured' => true,
            'is_breaking' => false,
            'is_repeated' => false,
            'allow_comment' => true,
            'allow_share' => true,
            'allow_download' => false,
            'meta_title' => 'Không đổi',
            'meta_description' => 'Không đổi desc',
            'meta_keywords' => 'khong,doi',
        ],
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'info');

    $activity->refresh();
    expect($activity->version)->toBe(1);
});

test('update action handles remove_thumbnail and remove_banner and cleans polymorphic media', function () {
    Storage::fake('public');

    $disk = Storage::disk('public');
    $disk->put('charity-activities/thumbnails/thumb_test.jpg', 'fake-image-content');
    $disk->put('charity-activities/banners/banner_test.jpg', 'fake-banner-content');

    $activity = CharityActivity::create([
        'title' => 'Hoạt động xóa ảnh',
        'slug' => 'hoat-dong-xoa-anh',
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'thumbnail' => 'storage/charity-activities/thumbnails/thumb_test.jpg',
        'banner' => 'storage/charity-activities/banners/banner_test.jpg',
        'version' => 1,
    ]);

    $mediaThumb = TempleMedia::create([
        'disk' => 'public',
        'path' => 'charity-activities/thumbnails/thumb_test.jpg',
        'url' => 'storage/charity-activities/thumbnails/thumb_test.jpg',
        'file_name' => 'thumb_test.jpg',
        'original_name' => 'thumb_test.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'size' => 100,
        'title' => 'Thumb Test',
    ]);

    $mediaBanner = TempleMedia::create([
        'disk' => 'public',
        'path' => 'charity-activities/banners/banner_test.jpg',
        'url' => 'storage/charity-activities/banners/banner_test.jpg',
        'file_name' => 'banner_test.jpg',
        'original_name' => 'banner_test.jpg',
        'mime_type' => 'image/jpeg',
        'extension' => 'jpg',
        'size' => 100,
        'title' => 'Banner Test',
    ]);

    TempleModelHasMedia::create([
        'model_type' => CharityActivity::class,
        'model_id' => $activity->id,
        'media_id' => $mediaThumb->id,
        'collection_name' => 'thumbnail',
        'name' => 'Thumb Test',
    ]);

    TempleModelHasMedia::create([
        'model_type' => CharityActivity::class,
        'model_id' => $activity->id,
        'media_id' => $mediaBanner->id,
        'collection_name' => 'banner',
        'name' => 'Banner Test',
    ]);

    expect($activity->mediaAttachments()->count())->toBe(2);

    $payload = [
        'title' => 'Hoạt động xóa ảnh',
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
        'type' => 'difficult_circumstances',
        'tags' => ['Xóa ảnh'],
        'remove_thumbnail' => true,
        'remove_banner' => true,
    ];

    $response = $this->put(route('admin.charity-activity.update', $activity->id), $payload);

    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));
    $response->assertSessionHas('type', 'success');

    $activity->refresh();
    expect($activity->thumbnail)->toBeNull();
    expect($activity->banner)->toBeNull();
    expect($activity->version)->toBe(2);
    expect($activity->mediaAttachments()->count())->toBe(0);

    // Verify files deleted from disk
    expect($disk->exists('charity-activities/thumbnails/thumb_test.jpg'))->toBeFalse();
    expect($disk->exists('charity-activities/banners/banner_test.jpg'))->toBeFalse();
});

test('delete action soft deletes charity activity and its content_setting', function () {
    $activity = CharityActivity::create([
        'title' => 'Hoạt động xóa cùng setting',
        'slug' => 'hoat-dong-xoa-cung-setting',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $setting = ContentSetting::create([
        'content_type' => CharityActivity::class,
        'content_id' => $activity->id,
        'status' => 'draft',
        'sort_order' => 1,
        'slug' => 'hoat-dong-xoa-cung-setting-settings',
    ]);

    $response = $this->delete(route('admin.charity-activity.delete', $activity->id));

    $response->assertRedirect(route('admin.charity-activity.index'));

    $activity->refresh();
    expect($activity->trashed())->toBeTrue();

    $setting->refresh();
    expect($setting->trashed())->toBeTrue();
});

test('tags field is required on store and update', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'title' => 'Hoạt động thiếu tag',
        'content' => 'Nội dung',
        'status' => 'planned',
        // tags omitted
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);
    $response->assertSessionHasErrors(['tags']);

    $activity = CharityActivity::create([
        'title' => 'Hoạt động kiểm tra tag update',
        'slug' => 'hoat-dong-kiem-tra-tag-update',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'content' => 'Nội dung',
        'status' => 'planned',
        'version' => 1,
    ]);

    $updatePayload = [
        'version' => 1,
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'title' => 'Hoạt động kiểm tra tag update',
        'content' => 'Nội dung',
        'status' => 'planned',
        'tags' => [], // empty array
    ];

    $updateResponse = $this->put(route('admin.charity-activity.update', $activity->id), $updatePayload);
    $updateResponse->assertSessionHasErrors(['tags']);
});

test('description field is optional on create and update', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'title' => 'Hoạt động không có mô tả',
        'content' => '<p>Chỉ có nội dung, không có mô tả ngắn...</p>',
        'status' => 'planned',
        'tags' => ['Không mô tả'],
        // description omitted
    ];

    $response = $this->post(route('admin.charity-activity.store'), $payload);
    $activity = CharityActivity::where('title', 'Hoạt động không có mô tả')->first();

    expect($activity)->not->toBeNull();
    expect($activity->description)->toBeNull();
    $response->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));

    // Update with description null
    $updatePayload = [
        'version' => 1,
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'title' => 'Hoạt động không có mô tả cập nhật',
        'description' => null,
        'content' => '<p>Chỉ có nội dung cập nhật...</p>',
        'status' => 'ongoing',
        'tags' => ['Không mô tả'],
    ];

    $updateResponse = $this->put(route('admin.charity-activity.update', $activity->id), $updatePayload);
    $updateResponse->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity->id]));

    $activity->refresh();
    expect($activity->title)->toBe('Hoạt động không có mô tả cập nhật');
    expect($activity->description)->toBeNull();
});

test('content_setting sort_order is optional and allows duplicate values across activities', function () {
    $payload1 = [
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'title' => 'Hoạt động sắp xếp 1',
        'content' => 'Nội dung 1',
        'status' => 'planned',
        'tags' => ['Thứ tự'],
        'content_setting' => [
            'sort_order' => 10,
        ],
    ];

    $response1 = $this->post(route('admin.charity-activity.store'), $payload1);
    $activity1 = CharityActivity::where('title', 'Hoạt động sắp xếp 1')->first();
    expect($activity1)->not->toBeNull();
    $response1->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity1->id]));

    // Second activity with the SAME sort_order 10 (no unique constraint error)
    $payload2 = [
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'title' => 'Hoạt động sắp xếp 2 cùng thứ tự',
        'content' => 'Nội dung 2',
        'status' => 'planned',
        'tags' => ['Thứ tự'],
        'content_setting' => [
            'sort_order' => 10,
        ],
    ];

    $response2 = $this->post(route('admin.charity-activity.store'), $payload2);
    $activity2 = CharityActivity::where('title', 'Hoạt động sắp xếp 2 cùng thứ tự')->first();
    expect($activity2)->not->toBeNull();
    $response2->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity2->id]));

    // Third activity with sort_order null/empty
    $payload3 = [
        'fund_id' => $this->fund->id,
        'type' => 'difficult_circumstances',
        'title' => 'Hoạt động sắp xếp không có thứ tự',
        'content' => 'Nội dung 3',
        'status' => 'planned',
        'tags' => ['Thứ tự'],
        'content_setting' => [
            'sort_order' => null,
        ],
    ];

    $response3 = $this->post(route('admin.charity-activity.store'), $payload3);
    $activity3 = CharityActivity::where('title', 'Hoạt động sắp xếp không có thứ tự')->first();
    expect($activity3)->not->toBeNull();
    $response3->assertRedirect(route('admin.charity-activity.detail', ['id' => $activity3->id]));
});

test('index datatable returns structured json response when requested via ajax or format query', function () {
    CharityActivity::create([
        'title' => 'Hoạt động JSON Datatable',
        'slug' => 'hoat-dong-json-datatable',
        'fund_id' => $this->fund->id,
        'description' => 'Mô tả JSON Datatable',
        'content' => 'Nội dung chi tiết...',
        'status' => 'ongoing',
        'target_amount' => 50000000,
        'version' => 1,
    ]);

    $response = $this->getJson(route('admin.charity-activity.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'id',
                    'title',
                    'slug',
                    'description',
                    'type',
                    'type_label',
                    'status',
                    'status_label',
                    'status_badge',
                    'target_amount',
                    'target_amount_formatted',
                    'raised_amount',
                    'raised_amount_formatted',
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

    expect($response->json('success'))->toBeTrue();
    expect($response->json('recordsTotal'))->toBeGreaterThanOrEqual(1);
    expect($response->json('data.0.detail_url'))->toBe(route('admin.charity-activity.detail', $response->json('data.0.id')));
});

test('donation fund select in charity activity form excludes hidden funds', function () {
    $hiddenFund = DonationFund::create([
        'fund_name' => 'Quỹ Cứu Trợ Đã Bị Ẩn',
        'description' => 'Mô tả quỹ ẩn',
        'goal_amount' => 10000000.00,
        'raised_amount' => 0.00,
        'is_active' => false,
        'display_order' => 99,
    ]);

    $responseCreate = $this->get(route('admin.charity-activity.create'));
    $responseCreate->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/create')
            ->where('funds.0.label', 'Quỹ Hoạt Động Thiện Nguyện')
            ->has('funds', 1)
        );

    $activity = CharityActivity::create([
        'title' => 'Chương Trình Kiểm Tra Quỹ',
        'slug' => 'chuong-trinh-kiem-tra-quy',
        'description' => 'Mô tả',
        'content' => '<p>Chi tiết</p>',
        'status' => 'ongoing',
        'fund_id' => $this->fund->id,
        'version' => 1,
    ]);

    $responseDetail = $this->get(route('admin.charity-activity.detail', $activity->id));
    $responseDetail->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/charity-activity/show')
            ->where('funds.0.label', 'Quỹ Hoạt Động Thiện Nguyện')
            ->has('funds', 1)
        );
});

test('charity activity index search filters by fund name, enum label, and date format', function () {
    $otherFund = DonationFund::create([
        'fund_name' => 'Quỹ Khuyến Học Vùng Cao',
        'description' => 'Quỹ khuyến học',
        'goal_amount' => 100000000,
        'raised_amount' => 0,
        'is_active' => true,
        'display_order' => 2,
    ]);

    CharityActivity::create([
        'title' => 'Hoạt động 1',
        'slug' => 'hoat-dong-1',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'content' => '<p>Chi tiết 1</p>',
        'status' => 'planned',
    ]);

    $target = CharityActivity::create([
        'title' => 'Hoạt động 2',
        'slug' => 'hoat-dong-2',
        'fund_id' => $otherFund->id,
        'type' => 'disaster_relief',
        'content' => '<p>Chi tiết 2</p>',
        'status' => 'ongoing',
    ]);

    $this->getJson(route('admin.charity-activity.index', ['search' => 'Vùng Cao']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $target->id);

    $this->getJson(route('admin.charity-activity.index', ['search' => 'Cứu trợ thiên tai']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $target->id);

    $this->getJson(route('admin.charity-activity.index', ['search' => now()->format('d/m/Y')]))
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

test('charity activity stats cache is populated and invalidated on create, update, and delete', function () {
    $this->get(route('admin.charity-activity.index'))->assertOk();
    expect(Cache::has(CharityActivityService::STATS_CACHE_KEY))->toBeTrue();

    $activity = CharityActivity::create([
        'title' => 'Hoạt động Cache',
        'slug' => 'hoat-dong-cache',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'content' => '<p>Nội dung</p>',
        'status' => 'planned',
    ]);
    expect(Cache::has(CharityActivityService::STATS_CACHE_KEY))->toBeFalse();

    $this->get(route('admin.charity-activity.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('totalActivities', 1));

    $activity->update(['status' => 'ongoing']);
    expect(Cache::has(CharityActivityService::STATS_CACHE_KEY))->toBeFalse();

    $activity->delete();
    expect(Cache::has(CharityActivityService::STATS_CACHE_KEY))->toBeFalse();
});

test('store and update reject invalid canonical_url in content_setting', function () {
    $storeResponse = $this->post(route('admin.charity-activity.store'), [
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'title' => 'Kiểm tra Canonical URL',
        'content' => '<p>Nội dung</p>',
        'status' => 'planned',
        'tags' => ['SEO'],
        'content_setting' => [
            'canonical_url' => 'khong-phai-url-hop-le',
        ],
    ]);

    $storeResponse->assertSessionHasErrors(['content_setting.canonical_url']);

    $activity = CharityActivity::create([
        'title' => 'Kiểm tra Canonical URL Update',
        'slug' => 'kiem-tra-canonical-url-update',
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'content' => '<p>Nội dung</p>',
        'status' => 'planned',
        'version' => 1,
    ]);

    $updateResponse = $this->put(route('admin.charity-activity.update', $activity->id), [
        'fund_id' => $this->fund->id,
        'type' => 'education',
        'title' => 'Kiểm tra Canonical URL Update',
        'content' => '<p>Nội dung</p>',
        'status' => 'planned',
        'tags' => ['SEO'],
        'version' => 1,
        'content_setting' => [
            'canonical_url' => 'chuoi-khong-hop-le',
        ],
    ]);

    $updateResponse->assertSessionHasErrors(['content_setting.canonical_url']);
});
