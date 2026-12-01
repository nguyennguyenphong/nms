<?php

use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;

test('TempleScriptureDTO captures custom slug when provided', function () {
    $dto = TempleScriptureDTO::forCreate([
        'category_id' => 1,
        'title' => 'Kinh Pháp Cú',
        'slug' => 'custom-kinh-phap-cu',
        'summary' => 'Tóm tắt kinh pháp cú',
        'is_featured' => true,
        'is_public' => true,
    ], 1);

    expect($dto->title)->toBe('Kinh Pháp Cú');
    expect($dto->slug)->toBe('custom-kinh-phap-cu');
});

test('TempleScriptureDTO sets slug to null when omitted or empty', function () {
    $dto = TempleScriptureDTO::forCreate([
        'category_id' => 1,
        'title' => 'Kinh Kim Cang',
        'slug' => '   ',
        'summary' => 'Tóm tắt kinh kim cang',
        'is_featured' => false,
        'is_public' => true,
    ], 1);

    expect($dto->slug)->toBeNull();
});

test('TempleScriptureDTO captures custom slug or null when empty', function () {
    $dtoWithSlug = TempleScriptureDTO::forUpdate([
        'category_id' => 1,
        'title' => 'Kinh Kim Cang Updated',
        'slug' => 'kinh-kim-cang-updated',
        'summary' => 'Tóm tắt kinh kim cang mới',
        'is_featured' => false,
        'is_public' => true,
    ], 123, 1);

    expect($dtoWithSlug->slug)->toBe('kinh-kim-cang-updated');

    $dtoWithoutSlug = TempleScriptureDTO::forUpdate([
        'category_id' => 1,
        'title' => 'Kinh Kim Cang Updated',
        'slug' => '',
        'summary' => 'Tóm tắt kinh kim cang mới',
        'is_featured' => false,
        'is_public' => true,
    ], 123, 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
});
