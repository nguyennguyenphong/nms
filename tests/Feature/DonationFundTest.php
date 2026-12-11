<?php

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\DonationFund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');
});

test('index page renders inertia component with donation funds and stats', function () {
    DonationFund::create([
        'fund_name' => 'Quỹ Xây Chánh Điện',
        'description' => 'Mô tả quỹ xây chánh điện',
        'goal_amount' => 500000000.00,
        'raised_amount' => 100000000.00,
        'is_active' => true,
        'display_order' => 1,
    ]);

    $this->get(route('admin.donation-fund.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation-fund/index')
            ->has('funds.data', 1)
            ->where('funds.data.0.fund_name', 'Quỹ Xây Chánh Điện')
            ->where('stats.total', 1)
            ->where('stats.active', 1)
            ->where('stats.hidden', 0)
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('create page renders inertia form', function () {
    $this->get(route('admin.donation-fund.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation-fund/create')
            ->has('urls.index')
            ->has('urls.store')
        );
});

test('store action creates a new donation fund and records activity log', function () {
    $payload = [
        'fund_name' => 'Quỹ Phóng Sanh Phật Đản',
        'description' => 'Tích đức phóng sanh nhân ngày Phật Đản',
        'goal_amount' => 50000000,
        'raised_amount' => 0,
        'start_date' => '2026-05-01',
        'end_date' => '2026-05-30',
        'is_active' => true,
        'display_order' => 2,
    ];

    $response = $this->post(route('admin.donation-fund.store'), $payload);

    $fund = DonationFund::where('fund_name', 'Quỹ Phóng Sanh Phật Đản')->first();

    expect($fund)->not->toBeNull();
    expect($fund->id)->not->toBeNull();
    expect($fund->slug)->toBe('quy-phong-sanh-phat-dan');
    expect($fund->display_order)->toBe(2);

    $response->assertRedirect(route('admin.donation-fund.detail', ['id' => $fund->id]));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.created'));

    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', DonationFund::class)
        ->where('record_id', $fund->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action enforces minimum 5 characters on fund_name', function () {
    $response = $this->post(route('admin.donation-fund.store'), [
        'fund_name' => 'Quỹ',
        'is_active' => true,
    ]);

    $response->assertSessionHasErrors(['fund_name']);
});

test('detail page renders inertia view', function () {
    $fund = DonationFund::create([
        'slug' => 'quy-duc-chuong',
        'fund_name' => 'Quỹ Đúc Chuông',
        'description' => 'Mô tả quỹ đúc chuông',
        'goal_amount' => 200000000.00,
        'raised_amount' => 50000000.00,
        'is_active' => true,
        'display_order' => 3,
    ]);

    $this->get(route('admin.donation-fund.detail', $fund->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation-fund/show')
            ->where('item.id', $fund->id)
            ->where('item.fund_name', 'Quỹ Đúc Chuông')
            ->has('urls.index')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );
});

test('update action updates donation fund and records activity log', function () {
    $fund = DonationFund::create([
        'slug' => 'ten-quy-ban-dau',
        'fund_name' => 'Tên Quỹ Ban Đầu',
        'description' => 'Mô tả ban đầu',
        'goal_amount' => 100000000.00,
        'raised_amount' => 10000000.00,
        'is_active' => true,
        'display_order' => 4,
    ]);

    $updatePayload = [
        'fund_name' => 'Tên Quỹ Đã Cập Nhật',
        'description' => 'Mô tả đã được chỉnh sửa',
        'goal_amount' => 150000000,
        'raised_amount' => 20000000,
        'start_date' => '2026-06-01',
        'end_date' => '2026-06-30',
        'is_active' => true,
        'display_order' => 4,
    ];

    $response = $this->put(route('admin.donation-fund.update', $fund->id), $updatePayload);

    $response->assertRedirect(route('admin.donation-fund.detail', ['id' => $fund->id]));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.updated'));

    $fund->refresh();
    expect($fund->fund_name)->toBe('Tên Quỹ Đã Cập Nhật');
    expect($fund->slug)->toBe('ten-quy-da-cap-nhat');

    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', DonationFund::class)
        ->where('record_id', $fund->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action returns info flash when no fields are modified', function () {
    $fund = DonationFund::create([
        'slug' => 'quy-khong-doi',
        'fund_name' => 'Quỹ Không Đổi',
        'description' => 'Mô tả',
        'goal_amount' => 100000000.00,
        'raised_amount' => 10000000.00,
        'is_active' => true,
        'display_order' => 5,
    ]);

    $payload = [
        'fund_name' => 'Quỹ Không Đổi',
        'slug' => 'quy-khong-doi',
        'description' => 'Mô tả',
        'goal_amount' => 100000000,
        'raised_amount' => 10000000,
        'is_active' => true,
        'display_order' => 5,
    ];

    $response = $this->put(route('admin.donation-fund.update', $fund->id), $payload);
    $response->assertRedirect(route('admin.donation-fund.detail', ['id' => $fund->id]));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('update action returns info flash when fund has null slug and null dates and no fields are modified', function () {
    $fund = DonationFund::create([
        'slug' => null,
        'fund_name' => 'Quỹ Không Có Slug',
        'description' => null,
        'goal_amount' => null,
        'raised_amount' => 0,
        'start_date' => null,
        'end_date' => null,
        'is_active' => true,
        'display_order' => 6,
    ]);

    $fund->refresh();

    $payload = [
        'fund_name' => 'Quỹ Không Có Slug',
        'slug' => $fund->slug,
        'description' => null,
        'goal_amount' => null,
        'raised_amount' => 0,
        'start_date' => null,
        'end_date' => null,
        'is_active' => true,
        'display_order' => 6,
    ];

    $response = $this->put(route('admin.donation-fund.update', $fund->id), $payload);
    $response->assertRedirect(route('admin.donation-fund.detail', ['id' => $fund->id]));
    $response->assertSessionHas('type', 'info');
    $response->assertSessionHas('message', trans('admin.messages.noChanges'));
});

test('store fails when display order conflicts with existing fund', function () {
    DonationFund::create([
        'fund_name' => 'Quỹ Tam Bảo',
        'description' => 'Mô tả quỹ tam bảo',
        'display_order' => 1,
        'is_active' => true,
    ]);

    $payload = [
        'fund_name' => 'Quỹ Trùng Thứ Tự',
        'description' => 'Cố gắng tạo với thứ tự trùng',
        'display_order' => 1,
        'is_active' => true,
    ];

    $response = $this->post(route('admin.donation-fund.store'), $payload);

    $response->assertSessionHas('type', 'error');
    expect(DonationFund::where('fund_name', 'Quỹ Trùng Thứ Tự')->exists())->toBeFalse();
});

test('confirm delete page renders inertia preview of fund and related donations', function () {
    $fund = DonationFund::create([
        'fund_name' => 'Quỹ Sắp Xóa',
        'description' => 'Quỹ chuẩn bị xóa',
        'display_order' => 5,
        'is_active' => true,
    ]);

    Donation::create([
        'fund_id' => $fund->id,
        'donor_name' => 'Phật Tử Nguyễn Văn A',
        'amount' => 500000.00,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $this->get(route('admin.donation-fund.confirmDelete', $fund->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation-fund/delete')
            ->where('item.id', $fund->id)
            ->where('item.fund_name', 'Quỹ Sắp Xóa')
            ->has('donations', 1)
            ->has('urls.index')
            ->has('urls.delete')
        );
});

test('destroy action soft deletes donation fund and records activity log', function () {
    $fund = DonationFund::create([
        'fund_name' => 'Quỹ Cần Xóa Mềm',
        'description' => 'Mô tả quỹ cần xóa',
        'display_order' => 6,
        'is_active' => true,
    ]);

    $response = $this->delete(route('admin.donation-fund.delete', $fund->id));

    $response->assertRedirect(route('admin.donation-fund.index'));
    $response->assertSessionHas('type', 'success');
    $response->assertSessionHas('message', trans('admin.messages.deleted'));

    $this->assertSoftDeleted('donation_funds', ['id' => $fund->id]);

    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', DonationFund::class)
        ->where('record_id', $fund->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('index datatable returns structured json response when requested via ajax or format query', function () {
    DonationFund::create([
        'fund_name' => 'Quỹ Trợ Duyên',
        'description' => 'Mô tả quỹ trợ duyên',
        'display_order' => 1,
        'is_active' => true,
    ]);

    $response = $this->getJson(route('admin.donation-fund.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'slug',
                    'fund_name',
                    'description',
                    'goal_amount',
                    'raised_amount',
                    'start_date',
                    'end_date',
                    'is_active',
                    'display_order',
                    'created_name',
                    'updated_name',
                    'created_at',
                    'updated_at',
                    'created_at_formatted',
                    'updated_at_formatted',
                    'detail_url',
                    'delete_url',
                    'delete_confirmation_url',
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
    expect($response->json('data.0.detail_url'))->toBe(route('admin.donation-fund.detail', $response->json('data.0.id')));
});

test('destroy action soft deletes fund and cascades to associated donations', function () {
    $fund = DonationFund::create([
        'fund_name' => 'Quỹ Cần Xóa Kèm Donation',
        'description' => 'Mô tả',
        'display_order' => 20,
        'is_active' => true,
    ]);

    $donation = Donation::create([
        'fund_id' => $fund->id,
        'donor_name' => 'Phật tử cascade',
        'amount' => 500000,
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $response = $this->delete(route('admin.donation-fund.delete', $fund->id));

    $response->assertRedirect(route('admin.donation-fund.index'));

    $this->assertSoftDeleted('donation_funds', ['id' => $fund->id]);
    $this->assertSoftDeleted('donations', ['id' => $donation->id]);
});
