<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleScriptureCategory;

use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureCategoryRepositoryInterface;
use App\Modules\Admin\Domain\Exceptions\BusinessException;

/**
 * Handles hierarchical tree construction and max-depth validation for scripture categories.
 */
class TempleScriptureCategoryHierarchyService
{
    public const MAX_DEPTH = 3;

    public function __construct(
        private readonly TempleScriptureCategoryRepositoryInterface $repository,
    ) {}

    /**
     * Build tree-ordered parent options with level (1..3) and eligibility flags in a single query.
     *
     * @return array<int, array{id: int, parent_id: ?int, scripture_category_name: string, is_active: bool, level: int, can_be_parent: bool}>
     */
    public function getParentOptions(?int $excludeId = null): array
    {
        ['byId' => $byId, 'childrenMap' => $childrenMap] = $this->buildTreeIndex();

        $excludedIds = $excludeId !== null ? $this->collectSubtreeIds($excludeId, $childrenMap) : [];
        $subtreeHeight = $excludeId !== null ? $this->computeSubtreeHeight($excludeId, $childrenMap) : 1;
        $maxAllowedParentLevel = self::MAX_DEPTH - $subtreeHeight;

        $options = [];
        $appendBranch = function (int $parentKey, int $level) use (
            &$appendBranch,
            &$options,
            $byId,
            $childrenMap,
            $excludedIds,
            $maxAllowedParentLevel,
        ): void {
            foreach ($childrenMap[$parentKey] ?? [] as $id) {
                if (isset($excludedIds[$id]) || ! isset($byId[$id])) {
                    continue;
                }

                $item = $byId[$id];
                $options[] = [
                    'id' => $item['id'],
                    'parent_id' => $item['parent_id'],
                    'scripture_category_name' => $item['scripture_category_name'],
                    'is_active' => $item['is_active'],
                    'level' => $level,
                    'can_be_parent' => $level < self::MAX_DEPTH && $level <= $maxAllowedParentLevel,
                ];

                $appendBranch($id, $level + 1);
            }
        };

        $appendBranch(0, 1);

        return $options;
    }

    /**
     * Validate that assigning $parentId to $categoryId preserves acyclicity and max-depth <= 3.
     */
    public function validateParentHierarchy(?int $categoryId, ?int $parentId): void
    {
        if ($parentId === null) {
            return;
        }

        if ($categoryId !== null && $parentId === $categoryId) {
            throw new BusinessException(trans('pages/templeScriptureCategory.cannotBeOwnParent'));
        }

        ['byId' => $byId, 'childrenMap' => $childrenMap] = $this->buildTreeIndex();

        $parentLevel = $this->measureAncestorDepth($parentId, $categoryId, $byId);
        if ($parentLevel >= self::MAX_DEPTH) {
            throw new BusinessException(trans('pages/templeScriptureCategory.maxDepthParentExceeded'));
        }

        if ($categoryId !== null) {
            $subtreeHeight = $this->computeSubtreeHeight($categoryId, $childrenMap);
            if (($parentLevel + $subtreeHeight) > self::MAX_DEPTH) {
                throw new BusinessException(trans('pages/templeScriptureCategory.maxDepthSubtreeExceeded'));
            }
        }
    }

    /**
     * @return array{
     *     byId: array<int, array{id: int, parent_id: ?int, scripture_category_name: string, is_active: bool}>,
     *     childrenMap: array<int, array<int, int>>
     * }
     */
    private function buildTreeIndex(): array
    {
        $byId = [];
        $childrenMap = [];

        foreach ($this->repository->getHierarchyRows() as $row) {
            $byId[$row['id']] = $row;
            $childrenMap[$row['parent_id'] ?? 0][] = $row['id'];
        }

        return ['byId' => $byId, 'childrenMap' => $childrenMap];
    }

    /**
     * @param  array<int, array{id: int, parent_id: ?int, scripture_category_name: string, is_active: bool}>  $byId
     */
    private function measureAncestorDepth(int $parentId, ?int $categoryId, array $byId): int
    {
        $depth = 0;
        $cursorId = $parentId;
        $visited = [];

        while ($cursorId !== null) {
            if (isset($visited[$cursorId]) || ($categoryId !== null && $cursorId === $categoryId)) {
                throw new BusinessException(trans('pages/templeScriptureCategory.circularParent'));
            }

            if (! isset($byId[$cursorId])) {
                break;
            }

            $visited[$cursorId] = true;
            $depth++;
            $cursorId = $byId[$cursorId]['parent_id'];
        }

        return $depth;
    }

    /**
     * @param  array<int, array<int, int>>  $childrenMap
     * @return array<int, true>
     */
    private function collectSubtreeIds(int $rootId, array $childrenMap): array
    {
        $ids = [$rootId => true];
        $stack = [$rootId];

        while ($stack !== []) {
            $current = array_pop($stack);
            foreach ($childrenMap[$current] ?? [] as $childId) {
                if (! isset($ids[$childId])) {
                    $ids[$childId] = true;
                    $stack[] = $childId;
                }
            }
        }

        return $ids;
    }

    /**
     * @param  array<int, array<int, int>>  $childrenMap
     */
    private function computeSubtreeHeight(int $rootId, array $childrenMap): int
    {
        $children = $childrenMap[$rootId] ?? [];
        if ($children === []) {
            return 1;
        }

        $maxChildHeight = 0;
        foreach ($children as $childId) {
            $maxChildHeight = max($maxChildHeight, $this->computeSubtreeHeight($childId, $childrenMap));
        }

        return 1 + $maxChildHeight;
    }
}
