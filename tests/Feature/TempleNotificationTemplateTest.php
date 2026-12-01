<?php

use App\Models\ActivityLog;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

function validNotificationTemplatePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Thông báo lịch khóa tu',
        'slug' => '',
        'description' => 'Mẫu gửi lịch khóa tu đến thành viên.',
        'channel' => 'email',
        'subject' => 'Lịch khóa tu mới',
        'email_content' => 'Kính gửi {{ member_name }}, lịch khóa tu {{ event_title }}.',
        'sms_content' => '',
        'push_content' => '',
        'in_app_content' => '',
        'variables' => "member_name\nevent_title",
        'is_active' => '1',
    ], $overrides);
}

test('template index and create screens render with responsive controls', function () {
    $template = TempleNotificationTemplate::factory()->create([
        'code' => 'TMPL-ACTIVE-001',
        'name' => 'Mẫu đang hoạt động',
        'channel' => 'email',
        'is_active' => true,
    ]);

    $this->get(route('admin.temple-notification-template.index'))
        ->assertOk()
        ->assertSee('Quản lý mẫu thông báo')
        ->assertSee('Tạo mẫu thông báo')
        ->assertSee('Danh sách mẫu thông báo')
        ->assertSee($template->code)
        ->assertSee('Mẫu đang hoạt động')
        ->assertSee('Email')
        ->assertSee('Đang hoạt động');

    $this->get(route('admin.temple-notification-template.create'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('name="email_content"', false)
        ->assertSee('name="variables"', false);
});

test('store creates a template, normalizes variables, generates slug, and logs activity', function () {
    $response = $this->post(
        route('admin.temple-notification-template.store'),
        validNotificationTemplatePayload()
    );

    $template = TempleNotificationTemplate::query()->where('name', 'Thông báo lịch khóa tu')->first();

    expect($template)->not->toBeNull()
        ->and($template->code)->not->toBeEmpty()
        ->and($template->slug)->toBe('thong-bao-lich-khoa-tu')
        ->and($template->variables)->toBe(['member_name', 'event_title'])
        ->and($template->created_by)->toBe($this->user->id);

    $response->assertRedirect(route('admin.temple-notification-template.detail', $template->code))
        ->assertSessionHas('toast', fn ($toast) => $toast['type'] === 'success');
    expect(ActivityLog::query()
        ->where('action', 'create')
        ->where('model_type', TempleNotificationTemplate::class)
        ->where('record_id', $template->id)
        ->exists())->toBeTrue();
});

test('store validates channel content and variable identifiers', function () {
    $response = $this->from(route('admin.temple-notification-template.create'))
        ->post(route('admin.temple-notification-template.store'), validNotificationTemplatePayload([
            'email_content' => '',
            'variables' => "member-name\nmember-name",
        ]));

    $response->assertRedirect(route('admin.temple-notification-template.create'))
        ->assertSessionHasErrors(['email_content', 'variables.0', 'variables.1']);
});

test('store requires every content placeholder to be declared', function () {
    $response = $this->from(route('admin.temple-notification-template.create'))
        ->post(route('admin.temple-notification-template.store'), validNotificationTemplatePayload([
            'variables' => 'member_name',
        ]));

    $response->assertRedirect(route('admin.temple-notification-template.create'))
        ->assertSessionHasErrors('variables');
});

test('show and update screens persist nullable content and template status', function () {
    $template = TempleNotificationTemplate::factory()->create([
        'code' => 'TEMPLATE-UPDATE-001',
        'name' => 'Mẫu cũ',
        'slug' => 'mau-cu',
        'description' => 'Mô tả cũ',
        'channel' => 'email',
        'subject' => 'Chủ đề cũ',
        'email_content' => 'Nội dung cũ',
        'variables' => ['old_name'],
        'is_active' => true,
    ]);

    $this->get(route('admin.temple-notification-template.detail', $template->code))
        ->assertOk()
        ->assertSee('Cập nhật mẫu thông báo')
        ->assertSee('Mô tả cũ');

    $response = $this->put(
        route('admin.temple-notification-template.update', $template->code),
        validNotificationTemplatePayload([
            'name' => 'Mẫu mới',
            'slug' => 'mau-cu',
            'description' => '',
            'is_active' => '0',
            'email_content' => 'Nội dung mới không có biến.',
            'variables' => '',
        ])
    );

    $response->assertRedirect(route('admin.temple-notification-template.detail', $template->code))
        ->assertSessionHas('toast', fn ($toast) => $toast['type'] === 'success');
    $template->refresh();

    expect($template->name)->toBe('Mẫu mới')
        ->and($template->slug)->toBe('mau-moi')
        ->and($template->description)->toBeNull()
        ->and($template->variables)->toBeNull()
        ->and($template->is_active)->toBeFalse()
        ->and($template->updated_by)->toBe($this->user->id);
});

test('updating an unchanged template reports that no data changed', function () {
    $payload = validNotificationTemplatePayload();
    $template = TempleNotificationTemplate::factory()->create([
        'name' => $payload['name'],
        'slug' => 'thong-bao-lich-khoa-tu',
        'description' => $payload['description'],
        'channel' => $payload['channel'],
        'subject' => $payload['subject'],
        'email_content' => $payload['email_content'],
        'variables' => ['member_name', 'event_title'],
        'is_active' => true,
    ]);

    $response = $this->put(
        route('admin.temple-notification-template.update', $template->code),
        array_merge($payload, ['slug' => $template->slug])
    );

    $response->assertRedirect(route('admin.temple-notification-template.detail', $template->code))
        ->assertSessionHas('toast', fn ($toast) => $toast['type'] === 'info'
            && $toast['message'] === 'Không có dữ liệu nào thay đổi.');
});

test('index supports filtered json datatable responses', function () {
    TempleNotificationTemplate::factory()->create([
        'name' => 'Email Phật Đản',
        'channel' => 'email',
        'is_active' => true,
    ]);
    TempleNotificationTemplate::factory()->create([
        'name' => 'SMS khóa tu',
        'channel' => 'sms',
        'email_content' => null,
        'subject' => null,
        'is_active' => false,
    ]);

    $response = $this->getJson(route('admin.temple-notification-template.index', [
        'search' => 'Phật Đản',
        'channel' => 'email',
        'is_active' => '1',
        'per_page' => 25,
    ]));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [['id', 'code', 'name', 'channel', 'channel_label', 'status_label', 'detail_url']],
            'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            'recordsTotal',
            'recordsFiltered',
        ]);
    expect($response->json('meta.total'))->toBe(1)
        ->and($response->json('data.0.name'))->toBe('Email Phật Đản');
});

test('delete confirmation shows campaign references and soft deletes the template', function () {
    $template = TempleNotificationTemplate::factory()->create([
        'code' => 'TEMPLATE-DELETE-001',
        'name' => 'Mẫu cần xóa',
    ]);

    $this->get(route('admin.temple-notification-template.confirmDelete', $template->code))
        ->assertOk()
        ->assertSee($template->code)
        ->assertSee('Chuyển mẫu vào thùng rác?');

    $response = $this->delete(route('admin.temple-notification-template.delete', $template->code));

    $response->assertRedirect(route('admin.temple-notification-template.index'));
    $this->assertSoftDeleted('temple_notification_templates', ['id' => $template->id]);
    expect(ActivityLog::query()
        ->where('action', 'delete')
        ->where('model_type', TempleNotificationTemplate::class)
        ->where('record_id', $template->id)
        ->exists())->toBeTrue();
});
