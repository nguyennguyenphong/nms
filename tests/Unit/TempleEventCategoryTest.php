<?php

use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

test('create temple event category dto instantiates and serializes correctly', function () {
    $data = [
        'code' => 'TEC-UNIT-001',
        'event_category_name' => 'Lễ Cầu An',
        'slug' => 'le-cau-an',
        'is_active' => 1,
        'display_order' => 2,
        'description' => 'Mô tả lễ cầu an',
    ];

    $dto = TempleEventCategoryDTO::forCreate($data, 99);

    expect($dto->code)->toBe('TEC-UNIT-001');
    expect($dto->event_category_name)->toBe('Lễ Cầu An');
    expect($dto->slug)->toBe('le-cau-an');
    expect($dto->is_active)->toBe(1);
    expect($dto->display_order)->toBe(2);
    expect($dto->description)->toBe('Mô tả lễ cầu an');
    expect($dto->created_by)->toBe(99);
    expect($dto->updated_by)->toBe(99);

    $array = $dto->toArray();
    expect($array['event_category_name'])->toBe('Lễ Cầu An');
    expect($array['created_by'])->toBe(99);
});

test('update temple event category dto handles version and slug correctly', function () {
    $data = [
        'event_category_name' => 'Lễ Cầu Siêu',
        'slug' => 'le-cau-sieu',
        'is_active' => 0,
        'display_order' => 3,
        'version' => 4,
        'description' => 'Mô tả cập nhật',
    ];

    $dto = TempleEventCategoryDTO::forUpdate('TEC-UNIT-002', $data, 101);

    expect($dto->code)->toBe('TEC-UNIT-002');
    expect($dto->event_category_name)->toBe('Lễ Cầu Siêu');
    expect($dto->slug)->toBe('le-cau-sieu');
    expect($dto->is_active)->toBe(0);
    expect($dto->display_order)->toBe(3);
    expect($dto->version)->toBe(4);
    expect($dto->description)->toBe('Mô tả cập nhật');
    expect($dto->updated_by)->toBe(101);
});

test('domain entity getters return expected state', function () {
    $entity = new TempleEventCategoryEntity(
        id: 10,
        code: 'TEC-UNIT-003',
        slug: 'le-phat-dan',
        event_category_name: 'Lễ Phật Đản',
        description: 'Mô tả',
        is_active: 1,
        display_order: 1,
        version: 2
    );

    expect($entity->getId())->toBe(10);
    expect($entity->getCode())->toBe('TEC-UNIT-003');
    expect($entity->getSlug())->toBe('le-phat-dan');
    expect($entity->getEventCategoryName())->toBe('Lễ Phật Đản');
    expect($entity->getVersion())->toBe(2);
    expect($entity->getIsActive())->toBe(1);
});
