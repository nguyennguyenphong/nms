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
        'code' => 'TNC-PARENT-001',
        'notification_category_name' => 'Danh mục cha',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $childCategory = TempleNotificationCategory::create([
        'code' => 'TNC-CHILD-001',
        'parent_id' => $category->id,
        'notification_category_name' => 'Danh mục con',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $template = TempleNotificationTemplate::create([
        'code' => 'TMPL-CATEGORY-001',
        'name' => 'Template',
        'subject' => 'Tiêu đề',
        'channel' => 'email',
        'email_content' => 'Nội dung',
        'is_active' => true,
    ]);

    TempleNotificationCampaign::create([
        'code' => 'TNC-CAMPAIGN-001',
        'notification_category_id' => $category->id,
        'template_id' => $template->id,
        'title' => 'Chiến dịch trong danh mục',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->get(route('admin.temple-notification-category.confirmDelete', $category->code));

    $response->assertOk()
        ->assertSee('Chiến dịch trong danh mục')
        ->assertSee('Danh mục con')
        ->assertSee('chiến dịch thông báo')
        ->assertSee('danh mục cha');
});

test('create and edit forms offer only eligible parent categories', function () {
    $root = TempleNotificationCategory::create([
        'code' => 'TNC-PARENT-003',
        'notification_category_name' => 'Danh mục gốc',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $child = TempleNotificationCategory::create([
        'code' => 'TNC-CHILD-003',
        'parent_id' => $root->id,
        'notification_category_name' => 'Danh mục cấp hai',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    TempleNotificationCategory::create([
        'code' => 'TNC-GRANDCHILD-003',
        'parent_id' => $child->id,
        'notification_category_name' => 'Danh mục cấp ba',
        'display_order' => 3,
        'is_active' => true,
        'version' => 1,
    ]);

    $otherRoot = TempleNotificationCategory::create([
        'code' => 'TNC-PARENT-004',
        'notification_category_name' => 'Danh mục gốc khác',
        'display_order' => 4,
        'is_active' => true,
        'version' => 1,
    ]);

    TempleNotificationCategory::create([
        'code' => 'TNC-HIDDEN-003',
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

    $this->get(route('admin.temple-notification-category.detail', $root->code))
        ->assertOk()
        ->assertViewHas('parentCategories', function ($categories) use ($otherRoot) {
            return collect($categories)->pluck('id')->all() === [$otherRoot->id];
        });
});

test('category forms render the shared Bootstrap icon picker with common icons', function () {
    $response = $this->get(route('admin.temple-notification-category.create'));

    $response
        ->assertOk()
        ->assertSee('bi bi-person-circle')
        ->assertSee('bi bi-whatsapp')
        ->assertSee('bi bi-cash-coin')
        ->assertSee('WhatsApp');

    expect($response->getContent())->toContain('&quot;maxOptions&quot;:null');
});

test('delete soft deletes category campaigns and detaches child categories', function () {
    $category = TempleNotificationCategory::create([
        'code' => 'TNC-PARENT-002',
        'notification_category_name' => 'Danh mục cần xóa',
        'display_order' => 1,
        'is_active' => true,
        'version' => 1,
    ]);

    $childCategory = TempleNotificationCategory::create([
        'code' => 'TNC-CHILD-002',
        'parent_id' => $category->id,
        'notification_category_name' => 'Danh mục giữ lại',
        'display_order' => 2,
        'is_active' => true,
        'version' => 1,
    ]);

    $template = TempleNotificationTemplate::create([
        'code' => 'TMPL-CATEGORY-002',
        'name' => 'Template',
        'subject' => 'Tiêu đề',
        'channel' => 'email',
        'email_content' => 'Nội dung',
        'is_active' => true,
    ]);

    $campaign = TempleNotificationCampaign::create([
        'code' => 'TNC-CAMPAIGN-002',
        'notification_category_id' => $category->id,
        'template_id' => $template->id,
        'title' => 'Chiến dịch cần xóa mềm',
        'channel' => 'email',
        'target_type' => 'all_subscribers',
        'schedule_type' => 'immediate',
        'status' => 'draft',
    ]);

    $response = $this->delete(route('admin.temple-notification-category.delete', $category->code));

    $response->assertRedirect(route('admin.temple-notification-category.index'));
    $this->assertSoftDeleted('temple_notification_categories', ['id' => $category->id]);
    $this->assertSoftDeleted('temple_notification_campaigns', ['id' => $campaign->id]);

    $childCategory->refresh();
    expect($childCategory->parent_id)->toBeNull()
        ->and($childCategory->version)->toBe(2)
        ->and($childCategory->trashed())->toBeFalse();
});
