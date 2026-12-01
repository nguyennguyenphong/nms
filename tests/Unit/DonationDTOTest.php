<?php

use App\Modules\Admin\Application\DTOs\Donation\DonationDTO;

test('DonationDTO correctly parses array input with charity activity and receipt', function () {
    $data = [
        'fund_id' => '3',
        'buddhist_id' => '12',
        'donor_name' => 'Lê Văn E',
        'donor_phone' => '0912345678',
        'donor_email' => 'levane@example.com',
        'is_anonymous' => '1',
        'amount' => '750000',
        'currency' => 'VND',
        'payment_method' => 'bank_transfer',
        'payment_reference' => 'BIDV-987654',
        'dedication_note' => 'Cúng dường xây dựng chánh điện',
        'related_event_id' => '4',
        'charity_activity_id' => '8',
        'status' => 'confirmed',
        'receipt_issued' => '1',
    ];

    $dto = DonationDTO::forCreate($data, 99);

    expect($dto->fund_id)->toBe(3)
        ->and($dto->buddhist_id)->toBe(12)
        ->and($dto->donor_name)->toBe('Lê Văn E')
        ->and($dto->is_anonymous)->toBe(1)
        ->and($dto->amount)->toBe(750000)
        ->and($dto->payment_method)->toBe('bank_transfer')
        ->and($dto->charity_activity_id)->toBe(8)
        ->and($dto->related_event_id)->toBe(4)
        ->and($dto->status)->toBe('confirmed')
        ->and($dto->receipt_issued)->toBe(1)
        ->and($dto->created_by)->toBe(99);

    $array = $dto->toArray();
    expect($array['fund_id'])->toBe(3)
        ->and($array['charity_activity_id'])->toBe(8)
        ->and($array['receipt_issued'])->toBe(1);
});

test('DonationDTO defaults payment_method and status when omitted', function () {
    $data = [
        'donor_name' => 'Nguyễn Thị Hoa',
        'amount' => 100000,
    ];

    $dto = DonationDTO::forCreate($data, 1);

    expect($dto->donor_name)->toBe('Nguyễn Thị Hoa')
        ->and($dto->payment_method)->toBe('cash')
        ->and($dto->status)->toBe('pending');
});

test('DonationDTO correctly parses array input and preserves version', function () {
    $data = [
        'donor_name' => 'Phạm Thị F',
        'is_anonymous' => 0,
        'amount' => 300000,
        'version' => 4,
        'charity_activity_id' => 2,
        'receipt_issued' => 0,
    ];

    $dto = DonationDTO::forUpdate($data, 'DON-ABC12345', 10);

    expect($dto->code)->toBe('DON-ABC12345')
        ->and($dto->donor_name)->toBe('Phạm Thị F')
        ->and($dto->payment_method)->toBe('cash')
        ->and($dto->status)->toBe('pending')
        ->and($dto->version)->toBe(4)
        ->and($dto->charity_activity_id)->toBe(2)
        ->and($dto->updated_by)->toBe(10);
});
