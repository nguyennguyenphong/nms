<?php

use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;

test('create temple news category dto instantiates and serializes correctly', function () {
    $data = [
        'news_category_name' => 'Tin Tức Phật Sự',
        'slug' => 'tin-tuc-phat-su',
        'is_active' => true,
        'display_order' => 2,
        'description' => 'Mô tả tin tức phật sự',
    ];

    $dto = TempleNewsCategoryDTO::forCreate($data, 99);

    expect($dto->id)->toBeNull();
    expect($dto->newsCategoryName)->toBe('Tin Tức Phật Sự');
    expect($dto->slug)->toBe('tin-tuc-phat-su');
    expect($dto->isActive)->toBeTrue();
    expect($dto->displayOrder)->toBe(2);
    expect($dto->description)->toBe('Mô tả tin tức phật sự');
    expect($dto->createdBy)->toBe(99);
    expect($dto->updatedBy)->toBe(99);

    $array = $dto->toArray();
    expect($array['news_category_name'])->toBe('Tin Tức Phật Sự');
    expect($array['created_by'])->toBe(99);
});

test('update temple news category dto handles version and slug correctly', function () {
    $data = [
        'news_category_name' => 'Hoạt Động Từ Thiện',
        'slug' => 'hoat-dong-tu-thien',
        'is_active' => false,
        'display_order' => 3,
        'version' => 4,
        'description' => 'Mô tả cập nhật',
    ];

    $dto = TempleNewsCategoryDTO::forUpdate(2, $data, 101);

    expect($dto->id)->toBe(2);
    expect($dto->newsCategoryName)->toBe('Hoạt Động Từ Thiện');
    expect($dto->slug)->toBe('hoat-dong-tu-thien');
    expect($dto->isActive)->toBeFalse();
    expect($dto->displayOrder)->toBe(3);
    expect($dto->version)->toBe(4);
    expect($dto->description)->toBe('Mô tả cập nhật');
    expect($dto->updatedBy)->toBe(101);
});

test('domain entity getters return expected state', function () {
    $entity = TempleNewsCategoryEntity::reconstitute([
        'id' => 10,
        'slug' => 'thong-bach',
        'news_category_name' => 'Thông Bạch',
        'description' => 'Mô tả',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 2,
    ]);

    expect($entity->getId())->toBe(10);
    expect($entity->getDisplayOrder())->toBe(1);
    expect($entity->getSlug())->toBe('thong-bach');
    expect($entity->getNewsCategoryName())->toBe('Thông Bạch');
    expect($entity->getVersion())->toBe(2);
    expect($entity->getIsActive())->toBeTrue();
});
