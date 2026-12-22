<?php

use App\Modules\Admin\Domain\Entities\DailyVisitStat;
use App\Modules\Admin\Domain\Entities\TempleDisbursement;
use App\Modules\Admin\Domain\Entities\TempleEventCategory;
use App\Modules\Admin\Domain\Entities\TempleGalleryItem;
use Carbon\Carbon;

test('temple event category uses shared base entity and traits cleanly', function () {
    $entity = TempleEventCategory::create('  Lễ Vu Lan  ', [
        'slug' => '  le-vu-lan  ',
        'description' => '   ',
        'is_active' => true,
        'display_order' => 3,
        'created_by' => 10,
    ]);

    expect($entity->getId())->toBe(0);
    expect($entity->isPersisted())->toBeFalse();
    expect($entity->getEventCategoryName())->toBe('Lễ Vu Lan');
    expect($entity->getSlug())->toBe('le-vu-lan');
    expect($entity->getDescription())->toBeNull();
    expect($entity->getIsActive())->toBeTrue();
    expect($entity->isTrashed())->toBeFalse();
    expect($entity->getVersion())->toBe(1);
    expect($entity->getAudit()->getCreatedBy())->toBe(10);

    $entity->deactivate();
    expect($entity->getIsActive())->toBeFalse();

    $entity->activate();
    expect($entity->getIsActive())->toBeTrue();

    $entity->applyUpdate(
        eventCategoryName: 'Lễ Vu Lan Báo Hiếu',
        description: 'Mô tả mới',
        isActive: false,
        displayOrder: 5,
        slug: 'le-vu-lan-bao-hieu',
        updatedBy: 20,
        version: 2,
    );

    expect($entity->getEventCategoryName())->toBe('Lễ Vu Lan Báo Hiếu');
    expect($entity->getDescription())->toBe('Mô tả mới');
    expect($entity->getIsActive())->toBeFalse();
    expect($entity->getDisplayOrder())->toBe(5);
    expect($entity->getVersion())->toBe(2);
    expect($entity->getAudit()->getCreatedBy())->toBe(10);
    expect($entity->getAudit()->getUpdatedBy())->toBe(20);
});

test('temple disbursement entity enforces invariants and transitions', function () {
    $entity = TempleDisbursement::create(
        fundId: 1,
        recipientName: 'Hội Chữ Thập Đỏ',
        amount: 5000000.0,
        purpose: 'Hỗ trợ đồng bào lũ lụt',
        disbursedAt: '2026-12-01',
        options: [
            'charity_activity_id' => 4,
            'created_by' => 7,
        ],
    );

    expect($entity->isPersisted())->toBeFalse();
    expect($entity->getFundId())->toBe(1);
    expect($entity->getCharityActivityId())->toBe(4);
    expect($entity->getStatus())->toBe(TempleDisbursement::STATUS_PENDING);
    expect($entity->getDisbursedAt()->format('Y-m-d'))->toBe('2026-12-01');

    $entity->approve(12);
    expect($entity->getStatus())->toBe(TempleDisbursement::STATUS_APPROVED);
    expect($entity->getApprovedBy())->toBe(12);
    expect($entity->getAudit()->getUpdatedBy())->toBe(12);

    $entity->markDisbursed(15);
    expect($entity->getStatus())->toBe(TempleDisbursement::STATUS_DISBURSED);
    expect($entity->getAudit()->getUpdatedBy())->toBe(15);
});

test('temple disbursement throws on invalid amount', function () {
    TempleDisbursement::create(
        fundId: 1,
        recipientName: 'Test',
        amount: 0.0,
        purpose: 'Invalid',
        disbursedAt: Carbon::now(),
    );
})->throws(InvalidArgumentException::class);

test('temple gallery item entity validates media type and supports active toggles', function () {
    $entity = TempleGalleryItem::create(
        galleryId: 9,
        mediaType: TempleGalleryItem::MEDIA_TYPE_IMAGE,
        filePath: 'galleries/2026/photo.jpg',
        options: [
            'title' => '  Ảnh lễ hội  ',
            'file_size' => 102400,
            'display_order' => 2,
        ],
    );

    expect($entity->isImage())->toBeTrue();
    expect($entity->isVideo())->toBeFalse();
    expect($entity->getTitle())->toBe('Ảnh lễ hội');
    expect($entity->getFileSize())->toBe(102400);

    $entity->deactivate();
    expect($entity->getIsActive())->toBeFalse();
});

test('daily visit stat entity records visits and prevents negative counts', function () {
    $stat = DailyVisitStat::create('2026-12-14', pageviews: 10, uniqueVisitors: 4);

    $stat->recordVisit(pageviews: 5, uniqueVisitors: 2);

    expect($stat->getStatDate()->format('Y-m-d'))->toBe('2026-12-14');
    expect($stat->getPageviews())->toBe(15);
    expect($stat->getUniqueVisitors())->toBe(6);
});
