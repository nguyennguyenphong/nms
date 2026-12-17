<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleGalleryCategory;

use App\Models\TempleGalleryCategory as TempleGalleryCategoryModel;
use App\Modules\Admin\Domain\Exceptions\BusinessException;

class TempleGalleryCategoryHierarchyService
{
    public function calculateDepthLevel(?int $parentId): int
    {
        if (empty($parentId)) {
            return 1;
        }

        $parent = TempleGalleryCategoryModel::query()->find($parentId);
        if (! $parent) {
            return 1;
        }

        return empty($parent->parent_id) ? 2 : 3;
    }

    public function validateParentDepth(?int $parentId): void
    {
        if (empty($parentId)) {
            return;
        }

        $parent = TempleGalleryCategoryModel::query()->find($parentId);
        if ($parent && $parent->getDepthLevel() >= 3) {
            throw new BusinessException('Danh mục cha đã đạt cấp thứ 3. Hệ thống chỉ cho phép tối đa 3 cấp danh mục.');
        }
    }

    public function validateParentForUpdate(int $categoryId, ?int $parentId): void
    {
        if ($parentId === null) {
            return;
        }

        if ($parentId === $categoryId) {
            throw new BusinessException('Không thể chọn chính danh mục này làm danh mục cha.');
        }

        if ($this->isDescendantOf($parentId, $categoryId)) {
            throw new BusinessException('Không thể chọn danh mục con làm danh mục cha.');
        }

        $this->validateSubtreeDepth($categoryId, $parentId);
    }

    public function validateSubtreeDepth(?int $categoryId, ?int $parentId): void
    {
        $parentDepth = $parentId ? $this->calculateDepthLevel($parentId) : 0;
        $maxSubtreeDepth = $categoryId ? $this->getSubtreeHeight($categoryId) : 1;

        if (($parentDepth + $maxSubtreeDepth) > 3) {
            throw new BusinessException('Cấu trúc phân cấp vượt quá giới hạn tối đa 3 cấp.');
        }
    }

    public function getSubtreeHeight(int $categoryId): int
    {
        $children = TempleGalleryCategoryModel::query()->where('parent_id', $categoryId)->get();
        if ($children->isEmpty()) {
            return 1;
        }

        $maxChildHeight = 0;
        foreach ($children as $child) {
            $maxChildHeight = max($maxChildHeight, $this->getSubtreeHeight((int) $child->id));
        }

        return 1 + $maxChildHeight;
    }

    public function isDescendantOf(int $candidateId, int $ancestorId): bool
    {
        $current = TempleGalleryCategoryModel::query()->find($candidateId);
        while ($current && $current->parent_id) {
            if ((int) $current->parent_id === $ancestorId) {
                return true;
            }
            $current = TempleGalleryCategoryModel::query()->find($current->parent_id);
        }

        return false;
    }
}
