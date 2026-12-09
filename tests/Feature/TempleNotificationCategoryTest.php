<?php

use App\Models\TempleNotificationCampaign;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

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

test('inertia pages render temple notification category index create show and delete', function () {
    $parent = TempleNotificationCategory::create([
        'slug' => 'thong-bao-cha-inertia',
        'notification_category_name' => 'Thông Báo Cha Inertia',
        'description' => 'Mô tả danh mục thông báo cha',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);

    TempleNotificationCategory::create([
        'slug' => 'thong-bao-con-inertia',
        'notification_category_name' => 'Thông Báo Con Inertia',
        'parent_id' => $parent->id,
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);

    $this->get(route('admin.temple-notification-category.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-notification-category/index')
            ->has('categories.data', 2)
            ->where('totalCategories', 2)
            ->where('totalActive', 2)
            ->has('filters')
            ->has('urls')
        );

    $this->get(route('admin.temple-notification-category.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-notification-category/create')
            ->has('parentCategories', 2)
            ->has('urls')
        );

    $this->get(route('admin.temple-notification-category.detail', $parent->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-notification-category/show')
            ->where('item.id', $parent->id)
            ->where('item.notification_category_name', 'Thông Báo Cha Inertia')
            ->has('parentCategories')
            ->has('urls')
        );

    $this->get(route('admin.temple-notification-category.confirmDelete', $parent->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-notification-category/delete')
            ->where('item.id', $parent->id)
            ->has('children', 1)
            ->has('campaigns')
            ->has('urls')
        );
});

test('request validation enforces minimum 5 characters for notification_category_name', function () {
    $response = $this->post(route('admin.temple-notification-category.store'), [
        'notification_category_name' => 'Abcd',
        'is_active' => true,
        'display_order' => 1,
    ]);

    $response->assertSessionHasErrors('notification_category_name');
    $response->assertSessionHas('type', 'error');
});

test('controller attaches parent_id field error when hierarchy depth exceeds three levels', function () {
    $root = TempleNotificationCategory::create([
        'slug' => 'root-depth-test',
        'notification_category_name' => 'Danh mục gốc cấp 1',
        'is_active' => true,
        'display_order' => 1,
        'version' => 1,
    ]);
    $level2 = TempleNotificationCategory::create([
        'parent_id' => $root->id,
        'slug' => 'level-2-depth-test',
        'notification_category_name' => 'Danh mục cấp 2',
        'is_active' => true,
        'display_order' => 2,
        'version' => 1,
    ]);
    $level3 = TempleNotificationCategory::create([
        'parent_id' => $level2->id,
        'slug' => 'level-3-depth-test',
        'notification_category_name' => 'Danh mục cấp 3',
        'is_active' => true,
        'display_order' => 3,
        'version' => 1,
    ]);

    $response = $this->post(route('admin.temple-notification-category.store'), [
        'notification_category_name' => 'Danh mục vượt quá 3 cấp',
        'parent_id' => $level3->id,
        'is_active' => true,
        'display_order' => 4,
    ]);

    $response->assertSessionHasErrors('parent_id');
    $response->assertSessionHas('type', 'error');
});
