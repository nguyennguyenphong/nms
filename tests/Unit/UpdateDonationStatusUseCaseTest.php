<?php

use App\Modules\Admin\Application\UseCases\Donation\UpdateDonationStatusUseCase;
use App\Modules\Admin\Domain\Entities\Donation;
use App\Modules\Admin\Application\Services\Donation\DonationService;
use Carbon\Carbon;

test('UpdateDonationStatusUseCase delegates to DonationService with current auth or default user', function () {
    $mockService = Mockery::mock(DonationService::class);
    $dummyEntity = Donation::create(
        code: 'DON-STATUS01',
        fund_id: 1,
        buddhist_id: null,
        donor_name: 'Phật tử Thiện Tâm',
        donor_phone: null,
        donor_email: null,
        is_anonymous: 0,
        amount: 200000,
        currency: 'VND',
        payment_method: 'cash',
        payment_reference: null,
        dedication_note: null,
        related_event_id: null,
        status: 'confirmed',
        confirmed_at: Carbon::now(),
        confirmed_by: 1,
        receipt_issued: 0,
        receipt_url: null,
        created_by: 1,
        updated_by: 1
    );

    $mockService->shouldReceive('updateStatus')
        ->once()
        ->with('DON-STATUS01', 'confirmed', Mockery::type('int'))
        ->andReturn($dummyEntity);

    $useCase = new UpdateDonationStatusUseCase($mockService);
    $result = $useCase->execute('DON-STATUS01', 'confirmed');

    expect($result->getCode())->toBe('DON-STATUS01')
        ->and($result->getStatus())->toBe('confirmed');
});
