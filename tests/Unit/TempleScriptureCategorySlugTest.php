<?php

use App\Modules\Admin\Application\DTOs\TempleScriptureCategory\TempleScriptureCategoryDTO;

test('TempleScriptureCategoryDTO captures custom slug when provided', function () {
    $dto = TempleScriptureCategoryDTO::forCreate([
        'scripture_category_name' => 'Kinh Bát Nhã',
        'slug' => 'custom-slug-bat-nha',
        'is_active' => 1,
    ], 1);

    expect($dto->scripture_category_name)->toBe('Kinh Bát Nhã');
    expect($dto->slug)->toBe('custom-slug-bat-nha');
});

test('TempleScriptureCategoryDTO sets slug to null when omitted or empty', function () {
    $dto = TempleScriptureCategoryDTO::forCreate([
        'scripture_category_name' => 'Kinh Hoa Nghiêm',
        'slug' => '   ',
        'is_active' => 1,
    ], 1);

    expect($dto->slug)->toBeNull();
});

test('TempleScriptureCategoryDTO captures custom slug or null when empty', function () {
    $dtoWithSlug = TempleScriptureCategoryDTO::forUpdate([
        'scripture_category_name' => 'Kinh Bát Nhã Updated',
        'slug' => 'custom-slug-updated',
        'version' => 1,
        'is_active' => 1,
    ], 'test-code', 1);

    expect($dtoWithSlug->slug)->toBe('custom-slug-updated');

    $dtoWithoutSlug = TempleScriptureCategoryDTO::forUpdate([
        'scripture_category_name' => 'Kinh Bát Nhã Updated',
        'slug' => '',
        'version' => 1,
        'is_active' => 1,
    ], 'test-code', 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
});
