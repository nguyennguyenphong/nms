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

    $this->fund = DonationFund::create([
        'fund_name' => 'Quỹ Xây Chánh Điện',
        'description' => 'Mô tả quỹ xây chánh điện',
        'goal_amount' => 500000000.00,
        'raised_amount' => 100000000.00,
        'is_active' => true,
        'display_order' => 1,
    ]);
});

test('index page renders inertia component with donations, stats, and camelCase filters', function () {
    Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Văn A',
        'amount' => 1000000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $this->get(route('admin.donation.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation/index')
            ->has('donations.data', 1)
            ->where('donations.data.0.donor_name', 'Nguyễn Văn A')
            ->where('stats.total', 1)
            ->where('stats.confirmed', 1)
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
            ->where('filters.perPage', 10)
            ->has('urls.index')
            ->has('urls.create')
        );
});

test('create page renders inertia form with options', function () {
    $this->get(route('admin.donation.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation/create')
            ->has('funds', 1)
            ->has('statuses')
            ->has('paymentMethods')
            ->has('urls.index')
            ->has('urls.store')
        );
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
    expect($donation->id)->not->toBeNull();
    expect($donation->version)->toBe(1);
    $response->assertRedirect(route('admin.donation.detail', ['id' => $donation->id]));

    // Verify activity log recorded creation
    $logExists = ActivityLog::where('action', 'create')
        ->where('model_type', Donation::class)
        ->where('record_id', $donation->id)
        ->exists();

    expect($logExists)->toBeTrue();
});

test('store action supports in-kind donations without monetary amount when item description is provided', function () {
    $invalid = $this->post(route('admin.donation.store'), [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử Hiện Vật',
        'payment_method' => 'in_kind',
        'amount' => 0,
    ]);
    $invalid->assertSessionHasErrors('payment_reference');

    $valid = $this->post(route('admin.donation.store'), [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử Hiện Vật',
        'payment_method' => 'in_kind',
        'amount' => 0,
        'payment_reference' => '100 kg gạo và 20 thùng nước suối',
        'status' => 'confirmed',
    ]);

    $donation = Donation::where('donor_name', 'Phật Tử Hiện Vật')->first();
    expect($donation)->not->toBeNull();
    expect($donation->amount)->toBe(0.0);
    expect($donation->payment_method)->toBe('in_kind');
    $valid->assertRedirect(route('admin.donation.detail', ['id' => $donation->id]));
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

test('store action uses the database-generated primary ID', function () {
    $payload = [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Ngô Văn Tự Chọn',
        'amount' => 1500000,
        'payment_method' => 'cash',
        'status' => 'pending',
    ];

    $response = $this->post(route('admin.donation.store'), $payload);

    $donation = Donation::where('donor_name', 'Ngô Văn Tự Chọn')->first();

    expect($donation)->not->toBeNull();
    expect($donation->id)->toBeGreaterThan(0);
    $response->assertRedirect(route('admin.donation.detail', ['id' => $donation->id]));
});

test('update action updates donation, increments version, and records activity log', function () {
    $donation = Donation::create([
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

    $response = $this->put(route('admin.donation.update', $donation->id), $updatePayload);

    $response->assertRedirect(route('admin.donation.detail', ['id' => $donation->id]));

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

    $response = $this->put(route('admin.donation.update', $donation->id), $payload);

    $response->assertRedirect(route('admin.donation.detail', ['id' => $donation->id]));
    $response->assertSessionHas('type', 'info');
    $donation->refresh();
    expect($donation->version)->toBe(1);
});

test('update action fails with optimistic locking error when version is stale', function () {
    $donation = Donation::create([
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

    $response = $this->put(route('admin.donation.update', $donation->id), $stalePayload);

    $response->assertSessionHas('type', 'error');
    $donation->refresh();
    expect($donation->version)->toBe(5);
    expect($donation->amount)->toBe(500000.0);
});

test('destroy action soft deletes donation and records activity log', function () {
    $donation = Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phạm Văn D',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $response = $this->delete(route('admin.donation.delete', $donation->id));

    $response->assertRedirect(route('admin.donation.index'));

    $this->assertSoftDeleted('donations', [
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
        'fund_id' => $this->fund->id,
        'donor_name' => 'Hoàng Thị E',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 1,
    ]);

    $response = $this->post(route('admin.donation.status', $donation->id), [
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
        'fund_id' => $this->fund->id,
        'donor_name' => 'Võ Thị F',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 3,
    ]);

    $response = $this->post(route('admin.donation.status', $donation->id), [
        'status' => 'confirmed',
        'version' => 1, // Stale version
    ]);

    $response->assertSessionHas('type', 'error');
    $donation->refresh();
    expect($donation->status)->toBe('pending');
    expect($donation->version)->toBe(3);
});

test('detail and delete confirmation pages render inertia views', function () {
    $donation = Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Nguyễn Thị Cúc',
        'amount' => 750000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'confirmed',
    ]);

    $this->get(route('admin.donation.detail', $donation->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation/show')
            ->where('item.donor_name', 'Nguyễn Thị Cúc')
            ->has('urls.update')
            ->has('urls.deleteConfirmation')
        );

    $this->get(route('admin.donation.confirmDelete', $donation->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/donation/delete')
            ->where('item.donor_name', 'Nguyễn Thị Cúc')
            ->has('urls.delete')
        );
});

test('index datatable returns structured json response when requested via ajax or format query', function () {
    Donation::create([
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
                    'id',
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
    expect($response->json('data.0.detail_url'))->toBe(route('admin.donation.detail', $response->json('data.0.id')));
});

test('update action fails with optimistic locking error when version is stale even without field changes', function () {
    $donation = Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Trần Văn K',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 4,
    ]);

    $response = $this->put(route('admin.donation.update', $donation->id), [
        'fund_id' => $this->fund->id,
        'donor_name' => 'Trần Văn K',
        'amount' => 500000,
        'payment_method' => 'cash',
        'status' => 'pending',
        'version' => 2,
    ]);

    $response->assertSessionHas('type', 'error');
    $donation->refresh();
    expect($donation->version)->toBe(4);
});

test('index search filters donations by fund name, enum label, and date format', function () {
    $otherFund = DonationFund::create([
        'fund_name' => 'Quỹ Từ Thiện Mùa Đông',
        'description' => 'Quỹ hỗ trợ mùa đông',
        'goal_amount' => 100000000,
        'raised_amount' => 0,
        'is_active' => true,
        'display_order' => 2,
    ]);

    Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử A',
        'amount' => 200000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
    ]);

    $target = Donation::create([
        'fund_id' => $otherFund->id,
        'donor_name' => 'Phật Tử B',
        'amount' => 300000,
        'currency' => 'VND',
        'payment_method' => 'momo',
        'status' => 'confirmed',
    ]);

    $this->getJson(route('admin.donation.index', ['search' => 'Mùa Đông']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $target->id);

    $this->getJson(route('admin.donation.index', ['search' => 'Ví MoMo']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $target->id);

    $this->getJson(route('admin.donation.index', ['search' => now()->format('d/m/Y')]))
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

test('donation stats cache is populated and invalidated on create, update, and delete', function () {
    $this->get(route('admin.donation.index'))->assertOk();
    expect(Illuminate\Support\Facades\Cache::has(App\Modules\Admin\Application\Services\Donation\DonationService::STATS_CACHE_KEY))->toBeTrue();

    $donation = Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử Cache',
        'amount' => 100000,
        'currency' => 'VND',
        'payment_method' => 'cash',
        'status' => 'pending',
    ]);
    expect(Illuminate\Support\Facades\Cache::has(App\Modules\Admin\Application\Services\Donation\DonationService::STATS_CACHE_KEY))->toBeFalse();

    $this->get(route('admin.donation.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('stats.total', 1));

    $donation->update(['status' => 'confirmed']);
    expect(Illuminate\Support\Facades\Cache::has(App\Modules\Admin\Application\Services\Donation\DonationService::STATS_CACHE_KEY))->toBeFalse();

    $donation->delete();
    expect(Illuminate\Support\Facades\Cache::has(App\Modules\Admin\Application\Services\Donation\DonationService::STATS_CACHE_KEY))->toBeFalse();
});

test('export pdf action downloads pdf receipt for donation', function () {
    $donation = Donation::create([
        'fund_id' => $this->fund->id,
        'donor_name' => 'Phật Tử Xuất PDF',
        'amount' => 500000,
        'currency' => 'VND',
        'payment_method' => 'bank_transfer',
        'status' => 'confirmed',
    ]);

    $response = $this->get(route('admin.donation.export-pdf', $donation->id));

    $response->assertOk();
    expect((string) $response->headers->get('content-type'))->toContain('application/pdf');
    preg_match_all('/\/Type\s*\/Page\b/', (string) $response->getContent(), $pageMatches);
    expect(count($pageMatches[0]))->toBe(2);
});
