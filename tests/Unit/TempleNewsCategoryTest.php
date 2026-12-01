<?php

use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;

test('create temple news category dto instantiates and serializes correctly', function () {
    $data = [
        'code' => 'TNC-UNIT-001',
        'news_category_name' => 'Tin Tức Phật Sự',
        'slug' => 'tin-tuc-phat-su',
        'is_active' => 1,
        'display_order' => 2,
        'description' => 'Mô tả tin tức phật sự',
    ];

    $dto = TempleNewsCategoryDTO::forCreate($data, 99);

    expect($dto->code)->toBe('TNC-UNIT-001');
    expect($dto->news_category_name)->toBe('Tin Tức Phật Sự');
    expect($dto->slug)->toBe('tin-tuc-phat-su');
    expect($dto->is_active)->toBe(1);
    expect($dto->display_order)->toBe(2);
    expect($dto->description)->toBe('Mô tả tin tức phật sự');
    expect($dto->created_by)->toBe(99);
    expect($dto->updated_by)->toBe(99);

    $array = $dto->toArray();
    expect($array['news_category_name'])->toBe('Tin Tức Phật Sự');
    expect($array['created_by'])->toBe(99);
});

test('update temple news category dto handles version and slug correctly', function () {
    $data = [
        'news_category_name' => 'Hoạt Động Từ Thiện',
        'slug' => 'hoat-dong-tu-thien',
        'is_active' => 0,
        'display_order' => 3,
        'version' => 4,
        'description' => 'Mô tả cập nhật',
    ];

    $dto = TempleNewsCategoryDTO::forUpdate('TNC-UNIT-002', $data, 101);

    expect($dto->code)->toBe('TNC-UNIT-002');
    expect($dto->news_category_name)->toBe('Hoạt Động Từ Thiện');
    expect($dto->slug)->toBe('hoat-dong-tu-thien');
    expect($dto->is_active)->toBe(0);
    expect($dto->display_order)->toBe(3);
    expect($dto->version)->toBe(4);
    expect($dto->description)->toBe('Mô tả cập nhật');
    expect($dto->updated_by)->toBe(101);
});

test('domain entity getters return expected state', function () {
    $entity = new TempleNewsCategoryEntity(
        id: 10,
        code: 'TNC-UNIT-003',
        slug: 'thong-bach',
        news_category_name: 'Thông Bạch',
        description: 'Mô tả',
        is_active: 1,
        display_order: 1,
        version: 2
    );

    expect($entity->getId())->toBe(10);
    expect($entity->getCode())->toBe('TNC-UNIT-003');
    expect($entity->getSlug())->toBe('thong-bach');
    expect($entity->getNewsCategoryName())->toBe('Thông Bạch');
    expect($entity->getVersion())->toBe(2);
    expect($entity->getIsActive())->toBe(1);
});
