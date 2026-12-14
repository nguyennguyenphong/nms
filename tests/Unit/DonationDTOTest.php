<?php

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;

test('DonationDTO correctly parses array input with charity activity and receipt', function () {
    $data = [
        'fund_id' => '3',
        'buddhist_id' => '12',
        'donor_name' => 'Lê Văn E',
        'donor_phone' => '0912345678',
        'donor_email' => 'levane@example.com',
        'is_anonymous' => true,
        'amount' => '750000',
        'currency' => 'VND',
        'payment_method' => 'bank_transfer',
        'payment_reference' => 'BIDV-987654',
        'dedication_note' => 'Cúng dường xây dựng chánh điện',
        'related_event_id' => '4',
        'charity_activity_id' => '8',
        'status' => 'confirmed',
        'receipt_issued' => true,
    ];

    $dto = DonationDTO::forCreate($data, 99);

    expect($dto->fundId)->toBe(3)
        ->and($dto->buddhistId)->toBe(12)
        ->and($dto->donorName)->toBe('Lê Văn E')
        ->and($dto->isAnonymous)->toBeTrue()
        ->and($dto->amount)->toBe(750000.0)
        ->and($dto->paymentMethod)->toBe('bank_transfer')
        ->and($dto->charityActivityId)->toBe(8)
        ->and($dto->relatedEventId)->toBe(4)
        ->and($dto->status)->toBe('confirmed')
        ->and($dto->receiptIssued)->toBeTrue()
        ->and($dto->createdBy)->toBe(99);

    $array = $dto->toArray();
    expect($array['fund_id'])->toBe(3)
        ->and($array['charity_activity_id'])->toBe(8)
        ->and($array['receipt_issued'])->toBeTrue();
});

test('DonationDTO defaults payment_method and status when omitted', function () {
    $data = [
        'donor_name' => 'Nguyễn Thị Hoa',
        'amount' => 100000,
    ];

    $dto = DonationDTO::forCreate($data, 1);

    expect($dto->donorName)->toBe('Nguyễn Thị Hoa')
        ->and($dto->paymentMethod)->toBe('cash')
        ->and($dto->status)->toBe('pending');
});

test('DonationDTO correctly parses array input and preserves version', function () {
    $data = [
        'donor_name' => 'Phạm Thị F',
        'is_anonymous' => false,
        'amount' => 300000,
        'version' => 4,
        'charity_activity_id' => 2,
        'receipt_issued' => false,
    ];

    $dto = DonationDTO::forUpdate($data, 12345, 10);

    expect($dto->id)->toBe(12345)
        ->and($dto->donorName)->toBe('Phạm Thị F')
        ->and($dto->paymentMethod)->toBe('cash')
        ->and($dto->status)->toBe('pending')
        ->and($dto->version)->toBe(4)
        ->and($dto->charityActivityId)->toBe(2)
        ->and($dto->updatedBy)->toBe(10);
});
