<?php

use App\Modules\Admin\Application\DTOs\TempleEventCategory\TempleEventCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleEventCategory as TempleEventCategoryEntity;

test('create temple event category dto instantiates and serializes correctly', function () {
    $data = [
        'event_category_name' => 'Lễ Cầu An',
        'slug' => 'le-cau-an',
        'is_active' => true,
        'display_order' => 2,
        'description' => 'Mô tả lễ cầu an',
    ];

    $dto = TempleEventCategoryDTO::forCreate($data, 99);

    expect($dto->id)->toBeNull();
    expect($dto->eventCategoryName)->toBe('Lễ Cầu An');
    expect($dto->slug)->toBe('le-cau-an');
    expect($dto->isActive)->toBeTrue();
    expect($dto->displayOrder)->toBe(2);
    expect($dto->description)->toBe('Mô tả lễ cầu an');
    expect($dto->createdBy)->toBe(99);
    expect($dto->updatedBy)->toBe(99);

    $array = $dto->toArray();
    expect($array['event_category_name'])->toBe('Lễ Cầu An');
    expect($array['created_by'])->toBe(99);
});

test('update temple event category dto handles version and slug correctly', function () {
    $data = [
        'event_category_name' => 'Lễ Cầu Siêu',
        'slug' => 'le-cau-sieu',
        'is_active' => false,
        'display_order' => 3,
        'version' => 4,
        'description' => 'Mô tả cập nhật',
    ];

    $dto = TempleEventCategoryDTO::forUpdate(2, $data, 101);

    expect($dto->id)->toBe(2);
    expect($dto->eventCategoryName)->toBe('Lễ Cầu Siêu');
    expect($dto->slug)->toBe('le-cau-sieu');
    expect($dto->isActive)->toBeFalse();
    expect($dto->displayOrder)->toBe(3);
    expect($dto->version)->toBe(4);
    expect($dto->description)->toBe('Mô tả cập nhật');
    expect($dto->updatedBy)->toBe(101);
});

test('domain entity getters return expected state', function () {
    $entity = TempleEventCategoryEntity::reconstitute([
        'id' => 10,
        'slug' => 'le-phat-dan',
        'event_category_name' => 'Lễ Phật Đản',
        'description' => 'Mô tả',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 2,
    ]);

    expect($entity->getId())->toBe(10);
    expect($entity->getDisplayOrder())->toBe(1);
    expect($entity->getSlug())->toBe('le-phat-dan');
    expect($entity->getEventCategoryName())->toBe('Lễ Phật Đản');
    expect($entity->getVersion())->toBe(2);
    expect($entity->getIsActive())->toBeTrue();
});
