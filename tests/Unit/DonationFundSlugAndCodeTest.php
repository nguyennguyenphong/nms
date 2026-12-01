<?php

use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\Services\DonationFund\DonationFundService;
use Illuminate\Support\Facades\DB;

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
    ], 'FUND-CODE-001', 1);

    expect($dtoWithSlug->slug)->toBe('quy-trung-tu-2026');

    $dtoWithoutSlug = DonationFundDTO::forUpdate([
        'fund_name' => 'Quỹ Trùng Tu',
        'slug' => '',
    ], 'FUND-CODE-001', 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
});

test('DonationFundService create delegates code and slug generation to model boot instead of generating UUID', function () {
    DB::shouldReceive('transaction')
        ->once()
        ->andReturnUsing(function ($callback) {
            return $callback();
        });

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

    $result = $service->create($dto);

    // Code must NOT be a UUID (it must be empty so Model boot creates it via generate_external_code)
    expect($capturedEntity->getCode())->toBe('');
    expect($capturedEntity->getSlug())->toBeNull();
    expect($capturedEntity->getFundName())->toBe('Quỹ Cúng Dường Trai Tăng');
    expect($capturedEntity->getDisplayOrder())->toBe(6);
});
