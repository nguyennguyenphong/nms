<?php

use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;

test('create temple gallery category dto instantiates and serializes correctly', function () {
    $data = [
        'parent_id' => 5,
        'gallery_category_name' => 'Hình Ảnh Lễ Hội',
        'slug' => 'hinh-anh-le-hoi',
        'is_active' => true,
        'display_order' => 2,
        'description' => 'Mô tả hình ảnh lễ hội',
    ];

    $dto = TempleGalleryCategoryDTO::forCreate($data, 99);

    expect($dto->id)->toBeNull();
    expect($dto->parent_id)->toBe(5);
    expect($dto->gallery_category_name)->toBe('Hình Ảnh Lễ Hội');
    expect($dto->slug)->toBe('hinh-anh-le-hoi');
    expect($dto->is_active)->toBeTrue();
    expect($dto->display_order)->toBe(2);
    expect($dto->description)->toBe('Mô tả hình ảnh lễ hội');
    expect($dto->created_by)->toBe(99);
    expect($dto->updated_by)->toBe(99);

    $array = $dto->toArray();
    expect($array['gallery_category_name'])->toBe('Hình Ảnh Lễ Hội');
    expect($array['created_by'])->toBe(99);
});

test('update temple gallery category dto handles version, parent and slug correctly', function () {
    $data = [
        'parent_id' => null,
        'gallery_category_name' => 'Hoạt Động Thiện Nguyện',
        'slug' => 'hoat-dong-thien-nguyen',
        'is_active' => false,
        'display_order' => 3,
        'version' => 4,
        'description' => 'Mô tả cập nhật',
    ];

    $dto = TempleGalleryCategoryDTO::forUpdate(2, $data, 101);

    expect($dto->id)->toBe(2);
    expect($dto->parent_id)->toBeNull();
    expect($dto->gallery_category_name)->toBe('Hoạt Động Thiện Nguyện');
    expect($dto->slug)->toBe('hoat-dong-thien-nguyen');
    expect($dto->is_active)->toBeFalse();
    expect($dto->display_order)->toBe(3);
    expect($dto->version)->toBe(4);
    expect($dto->description)->toBe('Mô tả cập nhật');
    expect($dto->updated_by)->toBe(101);
});

test('temple gallery category domain entity getters return expected state', function () {
    $entity = TempleGalleryCategoryEntity::reconstitute([
        'id' => 10,
        'parent_id' => 2,
        'slug' => 'album-xuan',
        'gallery_category_name' => 'Album Xuân',
        'description' => 'Mô tả',
        'cover_image' => 'cover.jpg',
        'is_active' => 1,
        'display_order' => 1,
        'version' => 2,
        'parent_name' => 'Album Năm',
        'depth_level' => 2,
    ]);

    expect($entity->getId())->toBe(10);
    expect($entity->getDisplayOrder())->toBe(1);
    expect($entity->getParentId())->toBe(2);
    expect($entity->getSlug())->toBe('album-xuan');
    expect($entity->getGalleryCategoryName())->toBe('Album Xuân');
    expect($entity->getVersion())->toBe(2);
    expect($entity->getIsActive())->toBeTrue();
    expect($entity->getParentName())->toBe('Album Năm');
    expect($entity->getDepthLevel())->toBe(2);
});
