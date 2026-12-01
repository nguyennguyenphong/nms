<?php

use App\Modules\Admin\Application\DTOs\TempleGallery\TempleGalleryDTO;
use App\Modules\Admin\Domain\Entities\TempleGallery as TempleGalleryEntity;
use Carbon\Carbon;

test('create temple gallery dto instantiates and formats correctly', function () {
    $data = [
        'code' => 'TGL-UNIT-001',
        'gallery_category_id' => 1,
        'title' => 'Lễ Phật Đản 2026',
        'slug' => 'le-phat-dan-2026',
        'description' => 'Mô tả album',
        'content' => 'Nội dung chi tiết',
        'thumbnail' => 'storage/temple-gallery/thumbnail/thumb.jpg',
        'banner' => 'storage/temple-gallery/banner/banner.jpg',
        'event_date' => '2026-05-15',
        'location' => 'Chánh điện',
        'photographer' => 'Ban truyền thông',
        'status' => 'published',
        'is_featured' => 1,
        'display_order' => 1,
    ];

    $dto = TempleGalleryDTO::forCreate($data, 42);

    expect($dto->code)->toBe('TGL-UNIT-001');
    expect($dto->gallery_category_id)->toBe(1);
    expect($dto->title)->toBe('Lễ Phật Đản 2026');
    expect($dto->slug)->toBe('le-phat-dan-2026');
    expect($dto->status)->toBe('published');
    expect($dto->is_featured)->toBe(1);
    expect($dto->display_order)->toBe(1);
    expect($dto->location)->toBe('Chánh điện');
    expect($dto->photographer)->toBe('Ban truyền thông');
    expect($dto->created_by)->toBe(42);
    expect($dto->updated_by)->toBe(42);
});

test('update temple gallery dto parses flags and version correctly', function () {
    $data = [
        'gallery_category_id' => 2,
        'title' => 'Đại Lễ Vu Lan',
        'slug' => 'dai-le-vu-lan',
        'description' => 'Mô tả cập nhật',
        'content' => 'Chi tiết',
        'status' => 'draft',
        'is_featured' => 0,
        'display_order' => 5,
        'version' => 3,
        'remove_thumbnail' => 1,
        'remove_banner' => 0,
    ];

    $dto = TempleGalleryDTO::forUpdate('TGL-UNIT-002', $data, 55);

    expect($dto->code)->toBe('TGL-UNIT-002');
    expect($dto->gallery_category_id)->toBe(2);
    expect($dto->title)->toBe('Đại Lễ Vu Lan');
    expect($dto->status)->toBe('draft');
    expect($dto->is_featured)->toBe(0);
    expect($dto->display_order)->toBe(5);
    expect($dto->version)->toBe(3);
    expect($dto->remove_thumbnail)->toBe(1);
    expect($dto->remove_banner)->toBe(0);
    expect($dto->updated_by)->toBe(55);
});

test('temple gallery domain entity methods return valid properties', function () {
    $entity = new TempleGalleryEntity(
        id: 7,
        code: 'TGL-UNIT-003',
        gallery_category_id: 3,
        title: 'Khóa Tu Mùa Hè',
        slug: 'khoa-tu-mua-he',
        description: 'Mô tả tóm tắt',
        content: 'Nội dung',
        thumbnail: 'thumb.jpg',
        banner: 'banner.jpg',
        event_date: Carbon::parse('2026-07-10'),
        location: 'Khuôn viên chùa',
        photographer: 'Phật tử Tâm Thiện',
        status: 'published',
        is_featured: 1,
        display_order: 2,
        view_count: 150,
        like_count: 20,
        share_count: 5,
        version: 1,
        category_name: 'Khóa Tu'
    );

    expect($entity->getId())->toBe(7);
    expect($entity->getCode())->toBe('TGL-UNIT-003');
    expect($entity->getTitle())->toBe('Khóa Tu Mùa Hè');
    expect($entity->getGalleryCategoryId())->toBe(3);
    expect($entity->getCategoryName())->toBe('Khóa Tu');
    expect($entity->getEventDate()->format('Y-m-d'))->toBe('2026-07-10');
    expect($entity->getLocation())->toBe('Khuôn viên chùa');
    expect($entity->getPhotographer())->toBe('Phật tử Tâm Thiện');
    expect($entity->getStatus())->toBe('published');
    expect($entity->getIsFeatured())->toBe(1);
    expect($entity->getViewCount())->toBe(150);
});
