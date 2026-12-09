<?php

use App\Models\TempleNotificationCategory;
use App\Modules\Admin\Application\DTOs\TempleNotificationCategory\TempleNotificationCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleNotificationCategoryRepositoryImpl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('TempleNotificationCategoryDTO captures custom slug and parent_id when provided', function () {
    $dto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Thông báo Khóa tu',
        'slug' => 'thong-bao-khoa-tu',
        'parent_id' => 5,
        'is_active' => true,
    ], 1);

    expect($dto->notification_category_name)->toBe('Thông báo Khóa tu');
    expect($dto->slug)->toBe('thong-bao-khoa-tu');
    expect($dto->parent_id)->toBe(5);
});

test('TempleNotificationCategoryDTO sets slug to null when omitted or empty', function () {
    $dto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Thông báo Lễ hội',
        'slug' => '   ',
        'is_active' => true,
    ], 1);

    expect($dto->slug)->toBeNull();
    expect($dto->parent_id)->toBeNull();
});

test('TempleNotificationCategoryDTO captures custom slug, version, and parent_id', function () {
    $dtoWithSlug = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => 'Thông báo Khóa tu Cập nhật',
        'slug' => 'thong-bao-khoa-tu-cap-nhat',
        'parent_id' => 2,
        'version' => 3,
        'is_active' => true,
    ], 1, 1);

    expect($dtoWithSlug->slug)->toBe('thong-bao-khoa-tu-cap-nhat');
    expect($dtoWithSlug->parent_id)->toBe(2);
    expect($dtoWithSlug->version)->toBe(3);

    $dtoWithoutSlug = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => 'Thông báo Khóa tu Cập nhật',
        'slug' => '',
        'is_active' => true,
    ], 1, 1);

    expect($dtoWithoutSlug->slug)->toBeNull();
    expect($dtoWithoutSlug->version)->toBe(1);
});

test('notification category service rejects a parent at level three on create', function () {
    $root = TempleNotificationCategory::create([
        'notification_category_name' => 'Root',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $child = TempleNotificationCategory::create([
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
        'is_active' => true,
    ], null);
    $grandchild = $service->create($validDto);

    expect($grandchild->getParentId())->toBe($child->id);

    $invalidDto = TempleNotificationCategoryDTO::forCreate([
        'notification_category_name' => 'Invalid fourth level',
        'parent_id' => $grandchild->getId(),
        'is_active' => true,
    ], null);

    expect(fn () => $service->create($invalidDto))
        ->toThrow(BusinessException::class, 'Danh mục cha đã đạt cấp thứ 3.');
});

test('notification category service rejects self and descendant parents on update', function () {
    $root = TempleNotificationCategory::create([
        'notification_category_name' => 'Root',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $child = TempleNotificationCategory::create([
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
        'is_active' => true,
        'version' => 1,
    ], $root->id, null);

    expect(fn () => $service->update($selfParentDto))
        ->toThrow(BusinessException::class, 'Không thể chọn chính danh mục này làm danh mục cha.');

    $descendantParentDto = TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $root->notification_category_name,
        'parent_id' => $child->id,
        'is_active' => true,
        'version' => 1,
    ], $root->id, null);

    expect(fn () => $service->update($descendantParentDto))
        ->toThrow(BusinessException::class, 'Không thể chọn danh mục con làm danh mục cha.');
});

test('notification category service rejects a move that would make its subtree exceed three levels', function () {
    $branch = TempleNotificationCategory::create([
        'notification_category_name' => 'Branch',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $branchChild = TempleNotificationCategory::create([
        'parent_id' => $branch->id,
        'notification_category_name' => 'Branch child',
        'is_active' => true,
        'display_order' => 2,
    ]);
    $targetRoot = TempleNotificationCategory::create([
        'notification_category_name' => 'Target root',
        'is_active' => true,
        'display_order' => 3,
    ]);
    $targetChild = TempleNotificationCategory::create([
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
        'is_active' => true,
        'version' => 1,
    ], $branch->id, null);

    expect(fn () => $service->update($dto))
        ->toThrow(BusinessException::class, 'Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
});

test('notification category service allows moving leaf under level 2 parent and 2-level subtree under level 1 parent', function () {
    $root = TempleNotificationCategory::create([
        'notification_category_name' => 'Root Level 1',
        'is_active' => true,
        'display_order' => 1,
    ]);
    $level2Parent = TempleNotificationCategory::create([
        'parent_id' => $root->id,
        'notification_category_name' => 'Parent Level 2',
        'is_active' => true,
        'display_order' => 2,
    ]);
    $leaf = TempleNotificationCategory::create([
        'notification_category_name' => 'Leaf Category',
        'is_active' => true,
        'display_order' => 3,
    ]);

    $service = new TempleNotificationCategoryService(
        new TempleNotificationCategoryRepositoryImpl(new TempleNotificationCategory)
    );

    $updatedLeaf = $service->update(TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $leaf->notification_category_name,
        'parent_id' => $level2Parent->id,
        'is_active' => true,
        'version' => 1,
    ], $leaf->id, null));

    expect($updatedLeaf->entity->getParentId())->toBe($level2Parent->id)
        ->and($updatedLeaf->entity->getDepthLevel())->toBe(3);

    $branchRoot = TempleNotificationCategory::create([
        'notification_category_name' => 'Branch Root',
        'is_active' => true,
        'display_order' => 4,
    ]);
    TempleNotificationCategory::create([
        'parent_id' => $branchRoot->id,
        'notification_category_name' => 'Branch Child',
        'is_active' => true,
        'display_order' => 5,
    ]);

    $updatedBranch = $service->update(TempleNotificationCategoryDTO::forUpdate([
        'notification_category_name' => $branchRoot->notification_category_name,
        'parent_id' => $root->id,
        'is_active' => true,
        'version' => 1,
    ], $branchRoot->id, null));

    expect($updatedBranch->entity->getParentId())->toBe($root->id)
        ->and($updatedBranch->entity->getDepthLevel())->toBe(2);
});
