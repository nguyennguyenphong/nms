<?php

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateRetreatCategoryUseCase
{
    public function __construct(
        protected readonly RetreatCategoryService $service
    ) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $existing = $this->service->findById($id);
        if (! $existing) {
            throw new NotFoundException('Retreat category not found.');
        }

        $expectedVersion = isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : $existing->getVersion();
        if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $newName = isset($data['retreat_category_name']) ? trim($data['retreat_category_name']) : $existing->getRetreatCategoryName();
        $newOrder = isset($data['display_order']) && $data['display_order'] !== '' && (int) $data['display_order'] > 0
            ? (int) $data['display_order']
            : $existing->getDisplayOrder();
        $newActive = filter_var($data['is_active'] ?? $existing->getIsActive(), FILTER_VALIDATE_BOOLEAN);
        $newSlug = ! empty($data['slug']) ? Str::slug($data['slug']) : ($existing->getSlug() ?: Str::slug($newName));
        $newDescription = array_key_exists('description', $data) ? $data['description'] : $existing->getDescription();

        $isDirty = trim($existing->getRetreatCategoryName()) !== $newName
            || (int) $existing->getDisplayOrder() !== $newOrder
            || $existing->getIsActive() !== $newActive
            || (string) $existing->getSlug() !== (string) $newSlug
            || (string) ($existing->getDescription() ?? '') !== (string) ($newDescription ?? '');

        if (! $isDirty) {
            return new UpdateResult($existing, false);
        }

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = RetreatCategoryEntity::update(
            id: $existing->getId(),
            retreat_category_name: $newName,
            display_order: $newOrder,
            is_active: $newActive,
            updated_by: $userId ? (int) $userId : null,
            slug: $newSlug,
            version: $expectedVersion,
            description: $newDescription,
        );

        $updated = $this->service->update($entity);

        return new UpdateResult($updated, true);
    }
}
