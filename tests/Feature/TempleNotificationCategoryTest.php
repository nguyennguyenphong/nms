<?php

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('confirm delete page previews campaigns and child categories', function () {
    $category = TempleNotificationCategory::create([
        'notification_category_name' => 'Danh mục cha',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $childCategory = TempleNotificationCategory::create([
        'parent_id' => $category->id,
        'notification_category_name' => 'Danh mục con',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $template = TempleNotificationTemplate::create([
        'name' => 'Template',
        'subject' => 'Tiêu đề',
        'channel' => 'email',
        'email_content' => 'Nội dung',
        'is_active' => true,
    ]);

    TempleNotificationCampaign::create([
        'notification_category_id' => $category->id,
        'template_id' => $template->id,
        'title' => 'Chiến dịch trong danh mục',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->get(route('admin.temple-notification-category.confirmDelete', $category->id));

    $response->assertOk()
        ->assertSee('Chiến dịch trong danh mục')
        ->assertSee('Danh mục con')
        ->assertSee('chiến dịch thông báo')
        ->assertSee('danh mục cha');
})->group('legacy-blade');

test('create and edit forms offer only eligible parent categories', function () {
    $root = TempleNotificationCategory::create([
        'notification_category_name' => 'Danh mục gốc',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $child = TempleNotificationCategory::create([
        'parent_id' => $root->id,
        'notification_category_name' => 'Danh mục cấp hai',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    TempleNotificationCategory::create([
        'parent_id' => $child->id,
        'notification_category_name' => 'Danh mục cấp ba',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    $otherRoot = TempleNotificationCategory::create([
        'notification_category_name' => 'Danh mục gốc khác',
        'display_order' => 4,
        'is_active' => true,
        'version' => 1,
    ]);

    TempleNotificationCategory::create([
        'notification_category_name' => 'Danh mục đang ẩn',
        'display_order' => 5,
        'is_active' => false,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-notification-category.create'))
        ->assertOk()
        ->assertViewHas('parentCategories', function ($categories) use ($root, $child, $otherRoot) {
            return collect($categories)->pluck('id')->all() === [$root->id, $child->id, $otherRoot->id];
        });

    $this->get(route('admin.temple-notification-category.detail', $root->id))
        ->assertOk()
        ->assertViewHas('parentCategories', function ($categories) use ($otherRoot) {
            return collect($categories)->pluck('id')->all() === [$otherRoot->id];
        });
})->group('legacy-blade');

test('category forms render the shared Bootstrap icon picker with common icons', function () {
    $response = $this->get(route('admin.temple-notification-category.create'));

    $response
        ->assertOk()
        ->assertSee('bi bi-person-circle')
        ->assertSee('bi bi-whatsapp')
        ->assertSee('bi bi-cash-coin')
        ->assertSee('WhatsApp');

    expect($response->getContent())->toContain('&quot;maxOptions&quot;:null');
})->group('legacy-blade');

test('delete soft deletes category campaigns and detaches child categories', function () {
    $category = TempleNotificationCategory::create([
        'notification_category_name' => 'Danh mục cần xóa',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $childCategory = TempleNotificationCategory::create([
        'parent_id' => $category->id,
        'notification_category_name' => 'Danh mục giữ lại',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $template = TempleNotificationTemplate::create([
        'name' => 'Template',
        'subject' => 'Tiêu đề',
        'channel' => 'email',
        'email_content' => 'Nội dung',
        'is_active' => true,
    ]);

    $campaign = TempleNotificationCampaign::create([
        'notification_category_id' => $category->id,
        'template_id' => $template->id,
        'title' => 'Chiến dịch cần xóa mềm',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->delete(route('admin.temple-notification-category.delete', $category->id));

    $response->assertRedirect(route('admin.temple-notification-category.index'));
    $this->assertSoftDeleted('temple_notification_categories', ['id' => $category->id]);
    $this->assertSoftDeleted('temple_notification_campaigns', ['id' => $campaign->id]);

    $childCategory->refresh();
    expect($childCategory->parent_id)->toBeNull()
        ->and($childCategory->version)->toBe(2)
        ->and($childCategory->trashed())->toBeFalse();
});
