<?php

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\DonationFund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->fund = DonationFund::create([
        'code' => 'FUND-TEST-001',
        'fund_name' => 'Quỹ Xây Chánh Điện',
        'description' => 'Mô tả quỹ xây chánh điện',
        'goal_amount' => 500000000.00,
        'raised_amount' => 100000000.00,
        'is_active' => 1,
        'display_order' => 1,
    ]);
});

test('index page lists donations successfully', function () {
    Donation::create([
        'code' => 'DON-TEST-001',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Văn A',
        'amount' => 1000000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $response = $this->get(route('admin.donation.index'));

    $response->assertStatus(200);
    $response->assertSee('Nguyễn Văn A');
});

test('create page renders successfully without showing audit storage information', function () {
    $response = $this->get(route('admin.donation.create'));

    $response->assertStatus(200);
    $response->assertSee('Ghi nhận công đức cúng dường');
    $response->assertDontSee('Thông tin lưu trữ hệ thống');
});

test('store action creates a new donation and records activity log', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Trần Thị B',
        'amount' => 500000,
        'payment_method' => 'bank_transfer',
        'status' => 'confirmed',
    ];

    $response = $this->post(route('admin.donation.store'), $payload);

    $donation = Donation::where('donor_name', 'Trần Thị B')->first();

    expect($donation)->not->toBeNull();
    expect($donation->code)->not->toBeNull();
    expect($donation->version)->toBe(1);
    $response->assertRedirect(route('admin.donation.detail', ['code' => $donation->code]));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', Donation::class)
        ->where('record_id', $donation->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action fails when fund_id is missing or non-existent', function () {
    $response = $this->post(route('admin.donation.store'), [
        'donor_name' => 'Nguyễn Không Quỹ',
        'amount' => 100000,
    ]);

    $response->assertSessionHasErrors('fund_id');

    $invalidResponse = $this->post(route('admin.donation.store'), [
        'donor_name' => 'Nguyễn Quỹ Ảo',
        'amount' => 100000,
        'fund_id' => 999999,
    ]);

    $invalidResponse->assertSessionHasErrors('fund_id');
});

test('store action preserves custom code when provided by user', function () {
    $payload = [
        'code' => 'DON-CUSTOM-999',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Ngô Văn Tự Chọn',
        'amount' => 1500000,
        'payment_method' => 'cash',
        'status' => 'pending',
    ];

    $response = $this->post(route('admin.donation.store'), $payload);

    $donation = Donation::where('donor_name', 'Ngô Văn Tự Chọn')->first();

    expect($donation)->not->toBeNull();
    expect($donation->code)->toBe('DON-CUSTOM-999');
    $response->assertRedirect(route('admin.donation.detail', ['code' => 'DON-CUSTOM-999']));
});

test('update action updates donation, increments version, and records activity log', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-002',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Lê Văn C',
        'amount' => 200000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $updatePayload = [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Lê Văn C Đã Đổi',
        'amount' => 300000,
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ];

    $response = $this->put(route('admin.donation.update', $donation->code), $updatePayload);

    $response->assertRedirect(route('admin.donation.detail', ['code' => $donation->code]));

    $donation->refresh();
    expect($donation->donor_name)->toBe('Lê Văn C Đã Đổi');
    expect($donation->amount)->toBe(300000.0);
    expect($donation->version)->toBe(2);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', Donation::class)
        ->where('record_id', $donation->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update action returns info toast when no fields are modified', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-NOCHANGE',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Văn A',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $payload = [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Văn A',
        'amount' => 500000,
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ];

    $response = $this->put(route('admin.donation.update', $donation->code), $payload);

    $response->assertRedirect(route('admin.donation.detail', ['code' => $donation->code]));
    $response->assertSessionHas('toast', fn ($toast) => $toast['type'] === 'info');
    $donation->refresh();
    expect($donation->version)->toBe(1);
});

test('update action fails with optimistic locking error when version is stale', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-003',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phan Văn X',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 5,
    ]);

    $stalePayload = [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phan Văn X Thử Sửa',
        'amount' => 600000,
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 3, // Stale version
    ];

    $response = $this->put(route('admin.donation.update', $donation->code), $stalePayload);

    $response->assertSessionHas('toast');
    $donation->refresh();
    expect($donation->version)->toBe(5);
    expect($donation->amount)->toBe(500000.0);
});

test('destroy action soft deletes donation and records activity log', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-004',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phạm Văn D',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.donation.delete', $donation->code));

    $response->assertRedirect(route('admin.donation.index'));

    $this->assertSoftDeleted('donations', [
        'id' => $donation->id,
    ]);

    // Verify activity log recorded delete
    $logExists = ActivityLog::where('action', 'delete')
        ->where('model_type', Donation::class)
        ->where('record_id', $donation->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update status action updates donation, increments version, and records activity log', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-005',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Hoàng Thị E',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $response = $this->post(route('admin.donation.status', $donation->code), [
        'status' => 'confirmed',
        'version' => 1,
    ]);

    $response->assertRedirect();

    $donation->refresh();
    expect($donation->status)->toBe('confirmed');
    expect($donation->version)->toBe(2);

    // Verify activity log recorded update
    $logExists = ActivityLog::where('action', 'update')
        ->where('model_type', Donation::class)
        ->where('record_id', $donation->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('update status action fails with optimistic locking error when version is stale', function () {
    $donation = Donation::create([
        'code' => 'DON-TEST-006',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Võ Thị F',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 3,
    ]);

    $response = $this->post(route('admin.donation.status', $donation->code), [
        'status' => 'confirmed',
        'version' => 1, // Stale version
    ]);

    $response->assertSessionHas('toast');
    $donation->refresh();
    expect($donation->status)->toBe('pending');
    expect($donation->version)->toBe(3);
});

test('detail page renders successfully with donation information', function () {
    $donation = Donation::create([
        'code' => 'DON-DETAIL-001',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Thị Cúc',
        'amount' => 750000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $response = $this->get(route('admin.donation.detail', $donation->code));

    $response->assertStatus(200);
    $response->assertSee('Nguyễn Thị Cúc');
    $response->assertSee('DON-DETAIL-001');
});

test('index datatable returns structured json response when requested via ajax or format query', function () {
    Donation::create([
        'code' => 'DON-JSON-001',
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử JSON',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $response = $this->getJson(route('admin.donation.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'code',
                    'donor_name',
                    'amount',
                    'amount_formatted',
                    'payment_method',
                    'payment_method_label',
                    'status',
                    'status_label',
                    'status_badge',
                    'fund_id',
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
    expect($response->json('data.0.detail_url'))->toBe(route('admin.donation.detail', 'DON-JSON-001'));
});
