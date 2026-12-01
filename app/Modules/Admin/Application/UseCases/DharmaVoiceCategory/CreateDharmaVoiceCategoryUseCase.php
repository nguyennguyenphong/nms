<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateDharmaVoiceCategoryUseCase
{
    protected DharmaVoiceCategoryService $service;

    public function __construct(DharmaVoiceCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): DharmaVoiceCategoryEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = DharmaVoiceCategoryEntity::create(
            code: ! empty($data['code']) ? $data['code'] : null,
            dharma_category_name: $data['dharma_category_name'] ?? '',
            slug: ! empty($data['slug']) ? $data['slug'] : null,
            description: $data['description'] ?? null,
            display_order: isset($data['display_order']) && $data['display_order'] !== '' ? (int) $data['display_order'] : 0,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            created_by: $userId ? (int) $userId : null,
            updated_by: $userId ? (int) $userId : null,
            version: 1
        );

        return $this->service->create($entity);
    }
}
