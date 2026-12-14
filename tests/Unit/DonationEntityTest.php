<?php

use App\Modules\Admin\Domain\Entities\Donation;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use Carbon\Carbon;

test('Donation entity can be created with valid attributes', function () {
    $entity = Donation::create(
        fundId: 1,
        buddhistId: 2,
        donorName: 'Nguyễn Văn A',
        donorPhone: '0901234567',
        donorEmail: 'nguyenvana@example.com',
        isAnonymous: false,
        amount: 500000,
        currency: 'VND',
        paymentMethod: 'bank_transfer',
        paymentReference: 'REF123456',
        dedicationNote: 'Cầu an cho gia đình',
        relatedEventId: 5,
        status: 'confirmed',
        confirmedAt: Carbon::now(),
        confirmedBy: 1,
        receiptIssued: true,
        receiptUrl: null,
        createdBy: 1,
        updatedBy: 1,
        charityActivityId: 3
    );

    expect($entity->getId())->toBe(0)
        ->and($entity->getFundId())->toBe(1)
        ->and($entity->getBuddhistId())->toBe(2)
        ->and($entity->getDonorName())->toBe('Nguyễn Văn A')
        ->and($entity->getAmount())->toBe(500000.0)
        ->and($entity->getPaymentMethod())->toBe('bank_transfer')
        ->and($entity->getStatus())->toBe('confirmed')
        ->and($entity->getCharityActivityId())->toBe(3)
        ->and($entity->getReceiptIssued())->toBeTrue()
        ->and($entity->getVersion())->toBe(1);
});

test('Donation entity succeeds with optional fund_id, payment_method, and status omitted', function () {
    $entity = Donation::create(
        fundId: null,
        buddhistId: null,
        donorName: 'Trần Văn Thiện',
        donorPhone: null,
        donorEmail: null,
        isAnonymous: false,
        amount: 50000,
        currency: 'VND',
        paymentMethod: null,
        paymentReference: null,
        dedicationNote: null,
        relatedEventId: null,
        status: null,
        confirmedAt: null,
        confirmedBy: null,
        receiptIssued: false,
        receiptUrl: null,
        createdBy: 1,
        updatedBy: 1
    );

    expect($entity->getDonorName())->toBe('Trần Văn Thiện')
        ->and($entity->getFundId())->toBe(1)
        ->and($entity->getPaymentMethod())->toBe('cash')
        ->and($entity->getStatus())->toBe('pending');
});

test('Donation entity fails when donor_name is omitted', function () {
    expect(function () {
        Donation::create(
            fundId: 1,
            buddhistId: null,
            donorName: '',
            donorPhone: null,
            donorEmail: null,
            isAnonymous: false,
            amount: 100000,
            currency: 'VND',
            paymentMethod: 'cash',
            paymentReference: null,
            dedicationNote: null,
            relatedEventId: null,
            status: 'pending',
            confirmedAt: null,
            confirmedBy: null,
            receiptIssued: false,
            receiptUrl: null,
            createdBy: 1,
            updatedBy: 1
        );
    })->toThrow(BusinessException::class, 'Họ tên người cúng dường không được để trống');
});

test('Donation entity fails when amount is less than 1000 VND', function () {
    expect(function () {
        Donation::create(
            fundId: 1,
            buddhistId: null,
            donorName: 'Nguyễn Văn C',
            donorPhone: null,
            donorEmail: null,
            isAnonymous: false,
            amount: 500,
            currency: 'VND',
            paymentMethod: 'cash',
            paymentReference: null,
            dedicationNote: null,
            relatedEventId: null,
            status: 'pending',
            confirmedAt: null,
            confirmedBy: null,
            receiptIssued: false,
            receiptUrl: null,
            createdBy: 1,
            updatedBy: 1
        );
    })->toThrow(BusinessException::class, 'Số tiền cúng dường tối thiểu là 1.000 VNĐ');
});

test('Donation entity supports update with versioning and charity activity', function () {
    $entity = Donation::update(
        id: 10,
        fundId: 2,
        buddhistId: 5,
        donorName: 'Trần Thị D',
        donorPhone: '0987654321',
        donorEmail: 'tranthid@example.com',
        isAnonymous: false,
        amount: 1000000,
        currency: 'VND',
        paymentMethod: 'momo',
        paymentReference: 'MOMO999',
        dedicationNote: 'Cầu siêu cho hương linh',
        relatedEventId: null,
        status: 'confirmed',
        confirmedAt: Carbon::now(),
        confirmedBy: 2,
        receiptIssued: true,
        receiptUrl: null,
        version: 3,
        updatedBy: 2,
        charityActivityId: 4
    );

    expect($entity->getId())->toBe(10)
        ->and($entity->getVersion())->toBe(3)
        ->and($entity->getCharityActivityId())->toBe(4)
        ->and($entity->getStatus())->toBe('confirmed');
});
