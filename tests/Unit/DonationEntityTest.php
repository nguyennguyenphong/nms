<?php

use App\Modules\Admin\Domain\Entities\Donation;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

test('Donation entity can be created with valid attributes', function () {
    $entity = Donation::create(
        code: 'DON-TEST001',
        fund_id: 1,
        buddhist_id: 2,
        donor_name: 'Nguyễn Văn A',
        donor_phone: '0901234567',
        donor_email: 'nguyenvana@example.com',
        is_anonymous: 0,
        amount: 500000,
        currency: 'VND',
        payment_method: 'bank_transfer',
        payment_reference: 'REF123456',
        dedication_note: 'Cầu an cho gia đình',
        related_event_id: 5,
        status: 'confirmed',
        confirmed_at: Carbon::now(),
        confirmed_by: 1,
        receipt_issued: 1,
        receipt_url: null,
        created_by: 1,
        updated_by: 1,
        charity_activity_id: 3
    );

    expect($entity->getCode())->toBe('DON-TEST001')
        ->and($entity->getFundId())->toBe(1)
        ->and($entity->getBuddhistId())->toBe(2)
        ->and($entity->getDonorName())->toBe('Nguyễn Văn A')
        ->and($entity->getAmount())->toBe(500000)
        ->and($entity->getPaymentMethod())->toBe('bank_transfer')
        ->and($entity->getStatus())->toBe('confirmed')
        ->and($entity->getCharityActivityId())->toBe(3)
        ->and($entity->getReceiptIssued())->toBe(1)
        ->and($entity->getVersion())->toBe(1);
});

test('Donation entity succeeds with optional fund_id, payment_method, and status omitted', function () {
    $entity = Donation::create(
        code: 'DON-TEST004',
        fund_id: null,
        buddhist_id: null,
        donor_name: 'Trần Văn Thiện',
        donor_phone: null,
        donor_email: null,
        is_anonymous: 0,
        amount: 50000,
        currency: 'VND',
        payment_method: null,
        payment_reference: null,
        dedication_note: null,
        related_event_id: null,
        status: null,
        confirmed_at: null,
        confirmed_by: null,
        receipt_issued: 0,
        receipt_url: null,
        created_by: 1,
        updated_by: 1
    );

    expect($entity->getDonorName())->toBe('Trần Văn Thiện')
        ->and($entity->getFundId())->toBe(1)
        ->and($entity->getPaymentMethod())->toBe('cash')
        ->and($entity->getStatus())->toBe('pending');
});

test('Donation entity fails when donor_name is omitted', function () {
    expect(function () {
        Donation::create(
            code: 'DON-TEST002',
            fund_id: 1,
            buddhist_id: null,
            donor_name: '',
            donor_phone: null,
            donor_email: null,
            is_anonymous: 0,
            amount: 100000,
            currency: 'VND',
            payment_method: 'cash',
            payment_reference: null,
            dedication_note: null,
            related_event_id: null,
            status: 'pending',
            confirmed_at: null,
            confirmed_by: null,
            receipt_issued: 0,
            receipt_url: null,
            created_by: 1,
            updated_by: 1
        );
    })->toThrow(BusinessException::class, 'Họ tên người cúng dường không được để trống');
});

test('Donation entity fails when amount is less than 1000 VND', function () {
    expect(function () {
        Donation::create(
            code: 'DON-TEST003',
            fund_id: 1,
            buddhist_id: null,
            donor_name: 'Nguyễn Văn C',
            donor_phone: null,
            donor_email: null,
            is_anonymous: 0,
            amount: 500,
            currency: 'VND',
            payment_method: 'cash',
            payment_reference: null,
            dedication_note: null,
            related_event_id: null,
            status: 'pending',
            confirmed_at: null,
            confirmed_by: null,
            receipt_issued: 0,
            receipt_url: null,
            created_by: 1,
            updated_by: 1
        );
    })->toThrow(BusinessException::class, 'Số tiền cúng dường tối thiểu là 1.000 VNĐ');
});

test('Donation entity supports update with versioning and charity activity', function () {
    $entity = Donation::update(
        id: 10,
        code: 'DON-TEST006',
        fund_id: 2,
        buddhist_id: 5,
        donor_name: 'Trần Thị D',
        donor_phone: '0987654321',
        donor_email: 'tranthid@example.com',
        is_anonymous: 0,
        amount: 1000000,
        currency: 'VND',
        payment_method: 'momo',
        payment_reference: 'MOMO999',
        dedication_note: 'Cầu siêu cho hương linh',
        related_event_id: null,
        status: 'confirmed',
        confirmed_at: Carbon::now(),
        confirmed_by: 2,
        receipt_issued: 1,
        receipt_url: null,
        version: 3,
        updated_by: 2,
        charity_activity_id: 4
    );

    expect($entity->getId())->toBe(10)
        ->and($entity->getVersion())->toBe(3)
        ->and($entity->getCharityActivityId())->toBe(4)
        ->and($entity->getStatus())->toBe('confirmed');
});
