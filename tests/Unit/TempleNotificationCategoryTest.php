<?php

use App\Models\TempleNotificationCategory;
use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNotificationCategoryRepositoryImpl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('TempleNotificationCategoryDTO captures custom slug, parent_id, and icon when provided', function () {
    $dto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Thông báo Khóa tu',
        'slug' => 'thong-bao-khoa-tu',
        'parent_id' => 5,
        'icon' => 'bi bi-bell',
        'is_active' => 1,
    ], 1);

    expect($dto->notification_category_name)->toBe('Thông báo Khóa tu');
    expect($dto->slug)->toBe('thong-bao-khoa-tu');
    expect($dto->parent_id)->toBe(5);
    expect($dto->icon)->toBe('bi bi-bell');
});

test('TempleNotificationCategoryDTO sets slug to null when omitted or empty', function () {
    $dto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Thông báo Lễ hội',
        'slug' => '   ',
        'is_active' => 1,
    ], 1);

    expect($dto->slug)->toBeNull();
    expect($dto->parent_id)->toBeNull();
});

test('TempleNotificationCategoryDTO captures custom slug, version, parent_id, and icon', function () {
    $dtoWithSlug = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => 'Thông báo Khóa tu Cập nhật',
        'slug' => 'thong-bao-khoa-tu-cap-nhat',
        'parent_id' => 2,
        'icon' => 'bi bi-megaphone',
        'version' => 3,
        'is_active' => 1,
    ], 'test-code', 1);

    expect($dtoWithSlug->slug)->toBe('thong-bao-khoa-tu-cap-nhat');
    expect($dtoWithSlug->parent_id)->toBe(2);
    expect($dtoWithSlug->icon)->toBe('bi bi-megaphone');
    expect($dtoWithSlug->version)->toBe(3);

    $dtoWithoutSlug = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => 'Thông báo Khóa tu Cập nhật',
        'slug' => '',
        'is_active' => 1,
    ], 'test-code', 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
    expect($dtoWithoutSlug->version)->toBe(1);
});

test('notification category service rejects a parent at level three on create', function () {
    $root = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-ROOT-001',
        'notification_category_name' => 'Root',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $child = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-CHILD-001',
        'parent_id' => $root->id,
        'notification_category_name' => 'Child',
        'is_active' => true,
        'display_order' => 2,
    ]);
    $service = new TempleNotificationCategoryService(
        new TempleNotificationCategoryRepositoryImpl(new TempleNotificationCategory)
    );
    $validDto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Grandchild',
        'parent_id' => $child->id,
        'is_active' => 1,
    ], null);
    $grandchild = $service->create($validDto);

    expect($grandchild->getParentId())->toBe($child->id);

    $invalidDto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Invalid fourth level',
        'parent_id' => $grandchild->getId(),
        'is_active' => 1,
    ], null);

    expect(fn () => $service->create($invalidDto))
        ->toThrow(BusinessException::class, 'Danh mục cha đã đạt cấp thứ 3.');
});

test('notification category service rejects self and descendant parents on update', function () {
    $root = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-ROOT-002',
        'notification_category_name' => 'Root',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $child = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-CHILD-002',
        'parent_id' => $root->id,
        'notification_category_name' => 'Child',
        'is_active' => true,
        'display_order' => 2,
    ]);
    $service = new TempleNotificationCategoryService(
        new TempleNotificationCategoryRepositoryImpl(new TempleNotificationCategory)
    );

    $selfParentDto = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $root->notification_category_name,
        'parent_id' => $root->id,
        'is_active' => 1,
        'version' => 1,
    ], $root->code, null);

    expect(fn () => $service->update($selfParentDto))
        ->toThrow(BusinessException::class, 'Không thể chọn chính danh mục này làm danh mục cha.');

    $descendantParentDto = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $root->notification_category_name,
        'parent_id' => $child->id,
        'is_active' => 1,
        'version' => 1,
    ], $root->code, null);

    expect(fn () => $service->update($descendantParentDto))
        ->toThrow(BusinessException::class, 'Không thể chọn danh mục con làm danh mục cha.');
});

test('notification category service rejects a move that would make its subtree exceed three levels', function () {
    $branch = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-BRANCH-001',
        'notification_category_name' => 'Branch',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $branchChild = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-BRANCH-CHILD-001',
        'parent_id' => $branch->id,
        'notification_category_name' => 'Branch child',
        'is_active' => true,
        'display_order' => 2,
    ]);
    $targetRoot = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-TARGET-001',
        'notification_category_name' => 'Target root',
        'is_active' => true,
        'display_order' => 3,
    ]);
    $targetChild = TempleNotificationCategory::create([
        'code' => 'TNC-UNIT-TARGET-CHILD-001',
        'parent_id' => $targetRoot->id,
        'notification_category_name' => 'Target child',
        'is_active' => true,
        'display_order' => 4,
    ]);
    $service = new TempleNotificationCategoryService(
        new TempleNotificationCategoryRepositoryImpl(new TempleNotificationCategory)
    );
    $dto = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $branch->notification_category_name,
        'parent_id' => $targetChild->id,
        'is_active' => 1,
        'version' => 1,
    ], $branch->code, null);

    expect(fn () => $service->update($dto))
        ->toThrow(BusinessException::class, 'Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
});
