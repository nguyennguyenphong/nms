<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Models\DharmaVoiceCategory;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateDharmaVoiceCategoryUseCase
{
    protected DharmaVoiceCategoryService $service;

    public function __construct(DharmaVoiceCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UpdateResult
    {
        $existing = $this->service->findByCode($code);
        if (! $existing) {
            throw new NotFoundException('Dharma voice category not found.');
        }

        $expectedVersion = isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : $existing->getVersion();
        if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $newName = isset($data['dharma_category_name']) ? trim($data['dharma_category_name']) : $existing->getDharmaCategoryName();
        $newOrder = isset($data['display_order']) && $data['display_order'] !== '' && (int) $data['display_order'] > 0
            ? (int) $data['display_order']
            : $existing->getDisplayOrder();
        $newActive = isset($data['is_active']) ? (int) $data['is_active'] : $existing->getIsActive();
        $newDescription = array_key_exists('description', $data) ? $data['description'] : $existing->getDescription();

        $nameChanged = trim($existing->getDharmaCategoryName()) !== $newName;
        $slugManuallyChanged = ! empty($data['slug']) && Str::slug($data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            $newSlug = Str::slug($data['slug']);
        } elseif ($nameChanged) {
            $modelInstance = DharmaVoiceCategory::where('code', $existing->getCode())->first();
            if ($modelInstance) {
                $newSlug = generate_unique_slug($modelInstance, $newName);
            } else {
                $newSlug = Str::slug($newName);
            }
        } else {
            $newSlug = $existing->getSlug();
        }

        $isDirty = trim($existing->getDharmaCategoryName()) !== $newName
            || (int) $existing->getDisplayOrder() !== $newOrder
            || (int) $existing->getIsActive() !== $newActive
            || (string) $existing->getDescription() !== (string) $newDescription
            || (string) $existing->getSlug() !== (string) $newSlug;

        if (! $isDirty) {
            return new UpdateResult($existing, false);
        }

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = DharmaVoiceCategoryEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            dharma_category_name: $newName,
            slug: $newSlug,
            description: $newDescription,
            display_order: $newOrder,
            is_active: $newActive,
            updated_by: $userId ? (int) $userId : null,
            version: $expectedVersion
        );

        $updated = $this->service->update($entity);

        return new UpdateResult($updated, true);
    }
}
