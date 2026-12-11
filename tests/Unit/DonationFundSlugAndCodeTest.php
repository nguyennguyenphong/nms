<?php

use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class);

test('DonationFundDTO preserves custom slug when provided', function () {
    $dto = DonationFundDTO::forCreate([
        'fund_name' => 'Quỹ Xây Chánh Điện',
        'slug' => 'quy-xay-chanh-dien-custom',
    ], 1);

    expect($dto->fund_name)->toBe('Quỹ Xây Chánh Điện');
    expect($dto->slug)->toBe('quy-xay-chanh-dien-custom');
});

test('DonationFundDTO sets slug to null when omitted or empty', function () {
    $dto = DonationFundDTO::forCreate([
        'fund_name' => 'Quỹ Tam Bảo',
        'slug' => '',
    ], 1);

    expect($dto->fund_name)->toBe('Quỹ Tam Bảo');
    expect($dto->slug)->toBeNull();
});

test('DonationFundDTO preserves custom slug or null when empty', function () {
    $dtoWithSlug = DonationFundDTO::forUpdate([
        'fund_name' => 'Quỹ Trùng Tu',
        'slug' => 'quy-trung-tu-2026',
    ], 1, 1);

    expect($dtoWithSlug->slug)->toBe('quy-trung-tu-2026');

    $dtoWithoutSlug = DonationFundDTO::forUpdate([
        'fund_name' => 'Quỹ Trùng Tu',
        'slug' => '',
    ], 1, 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
});

test('DonationFundService does not generate an external ID or slug', function () {
    DB::shouldReceive('transaction')
        ->once()
        ->andReturnUsing(fn ($callback) => $callback());

    Cache::shouldReceive('forget')
        ->once()
        ->with(DonationFundService::STATS_CACHE_KEY);

    $mockRepo = Mockery::mock(DonationFundRepositoryInterface::class);
    $mockRepo->shouldReceive('getMaxDisplayOrder')->andReturn(5);

    $capturedEntity = null;
    $mockRepo->shouldReceive('create')
        ->once()
        ->andReturnUsing(function (DonationFundEntity $entity) use (&$capturedEntity) {
            $capturedEntity = $entity;

            return $entity;
        });

    $service = new DonationFundService($mockRepo);

    $dto = DonationFundDTO::forCreate([
        'fund_name' => 'Quỹ Cúng Dường Trai Tăng',
        'slug' => null,
        'display_order' => null,
    ], 1);

    $service->create($dto);

    expect($capturedEntity->getId())->toBe(0);
    expect($capturedEntity->getSlug())->toBeNull();
    expect($capturedEntity->getFundName())->toBe('Quỹ Cúng Dường Trai Tăng');
    expect($capturedEntity->getDisplayOrder())->toBe(6);
});
