<?php

use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;

test('create temple news dto instantiates and serializes correctly', function () {
    $data = [
        'code' => 'TNEWS-UNIT-001',
        'category_id' => 10,
        'title' => 'Phật Sự Tháng 11 Tại Chùa Long Khánh',
        'slug' => 'phat-su-thang-11',
        'summary' => 'Tổng hợp tin tức hoạt động Phật sự',
        'content' => '<p>Chi tiết các khóa tu và hoạt động</p>',
        'video_url' => 'https://youtube.com/watch?v=sample',
        'author_id' => 1,
        'priority_level' => 2,
        'status' => 'published',
        'published_at' => '2026-11-13 10:00:00',
    ];

    $dto = TempleNewsDTO::forCreate($data, 99);

    expect($dto->code)->toBe('TNEWS-UNIT-001');
    expect($dto->category_id)->toBe(10);
    expect($dto->title)->toBe('Phật Sự Tháng 11 Tại Chùa Long Khánh');
    expect($dto->slug)->toBe('phat-su-thang-11');
    expect($dto->summary)->toBe('Tổng hợp tin tức hoạt động Phật sự');
    expect($dto->content)->toBe('<p>Chi tiết các khóa tu và hoạt động</p>');
    expect($dto->video_url)->toBe('https://youtube.com/watch?v=sample');
    expect($dto->author_id)->toBe(1);
    expect($dto->priority_level)->toBe(2);
    expect($dto->status)->toBe('published');
    expect($dto->published_at)->toBe('2026-11-13 10:00:00');
    expect($dto->created_by)->toBe(99);
    expect($dto->updated_by)->toBe(99);

    $array = $dto->toArray();
    expect($array['title'])->toBe('Phật Sự Tháng 11 Tại Chùa Long Khánh');
    expect($array['created_by'])->toBe(99);
});

test('update temple news dto handles version and image removal flags correctly', function () {
    $data = [
        'category_id' => 15,
        'title' => 'Thông Bạch Phật Đản PL.2568',
        'slug' => 'thong-bach-phat-dan-pl2568',
        'summary' => 'Tóm tắt thông bạch',
        'content' => '<p>Nội dung thông bạch</p>',
        'video_url' => null,
        'author_id' => 2,
        'priority_level' => 1,
        'status' => 'published',
        'published_at' => '2026-11-13 12:00:00',
        'remove_thumbnail' => 1,
        'remove_banner' => 1,
        'version' => 3,
    ];

    $dto = TempleNewsDTO::forUpdate($data, 'TNEWS-UNIT-002', 105);

    expect($dto->code)->toBe('TNEWS-UNIT-002');
    expect($dto->category_id)->toBe(15);
    expect($dto->title)->toBe('Thông Bạch Phật Đản PL.2568');
    expect($dto->slug)->toBe('thong-bach-phat-dan-pl2568');
    expect($dto->remove_thumbnail)->toBeTrue();
    expect($dto->remove_banner)->toBeTrue();
    expect($dto->version)->toBe(3);
    expect($dto->updated_by)->toBe(105);
});

test('domain entity getters and validation work correctly', function () {
    $entity = TempleNewsEntity::create(
        code: 'TNEWS-UNIT-003',
        category_id: 1,
        title: 'Lễ Đặt Đá Trùng Tu Chùa',
        slug: 'le-dat-da-trung-tu-chua',
        summary: 'Tóm tắt lễ đặt đá',
        content: '<p>Chi tiết lễ đặt đá</p>',
        video_url: null,
        author_id: 1,
        priority_level: 1,
        status: 'published',
        published_at: null,
        thumbnail: null,
        banner: null,
        content_setting: ['is_public' => 1],
        created_by: 1,
        updated_by: 1,
        version: 1
    );

    expect($entity->getCode())->toBe('TNEWS-UNIT-003');
    expect($entity->getTitle())->toBe('Lễ Đặt Đá Trùng Tu Chùa');
    expect($entity->getSlug())->toBe('le-dat-da-trung-tu-chua');
    expect($entity->getSummary())->toBe('Tóm tắt lễ đặt đá');
    expect($entity->getContent())->toBe('<p>Chi tiết lễ đặt đá</p>');
    expect($entity->getStatus())->toBe('published');
    expect($entity->getVersion())->toBe(1);
    expect($entity->getContentSetting())->toBe(['is_public' => 1]);
});

test('domain entity throws BusinessException on empty title, summary, or content', function () {
    expect(fn () => TempleNewsEntity::create(
        code: 'TNEWS-ERR',
        category_id: 1,
        title: '',
        slug: 'test',
        summary: 'summary',
        content: 'content'
    ))->toThrow(BusinessException::class, 'Tiêu đề tin tức không được để trống');

    expect(fn () => TempleNewsEntity::create(
        code: 'TNEWS-ERR',
        category_id: 1,
        title: 'Title',
        slug: 'test',
        summary: '',
        content: 'content'
    ))->toThrow(BusinessException::class, 'Tóm tắt tin tức không được để trống');

    expect(fn () => TempleNewsEntity::create(
        code: 'TNEWS-ERR',
        category_id: 1,
        title: 'Title',
        slug: 'test',
        summary: 'Summary',
        content: ''
    ))->toThrow(BusinessException::class, 'Nội dung tin tức không được để trống');
});
