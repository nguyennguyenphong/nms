<?php

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationStatusUseCase;
use App\Modules\Admin\Domain\Entities\Donation;
use Carbon\Carbon;

test('UpdateDonationStatusUseCase delegates to DonationService with current auth or default user', function () {
    $mockService = Mockery::mock(DonationService::class);
    $dummyEntity = Donation::create(
        fundId: 1,
        buddhistId: null,
        donorName: 'Phật tử Thiện Tâm',
        donorPhone: null,
        donorEmail: null,
        isAnonymous: false,
        amount: 200000,
        currency: 'VND',
        paymentMethod: 'cash',
        paymentReference: null,
        dedicationNote: null,
        relatedEventId: null,
        status: 'confirmed',
        confirmedAt: Carbon::now(),
        confirmedBy: 1,
        receiptIssued: false,
        receiptUrl: null,
        createdBy: 1,
        updatedBy: 1
    );

    $mockService->shouldReceive('updateStatus')
        ->once()
        ->with(1, 'confirmed', Mockery::type('int'))
        ->andReturn($dummyEntity);

    $useCase = new UpdateDonationStatusUseCase($mockService);
    $result = $useCase->execute(1, 'confirmed');

    expect($result->getId())->toBe(0)
        ->and($result->getStatus())->toBe('confirmed');
});
