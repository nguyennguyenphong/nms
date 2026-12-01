<?php

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateRetreatCategoryUseCase
{
    protected RetreatCategoryService $service;

    public function __construct(RetreatCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): RetreatCategoryEntity
    {
        $displayOrder = isset($data['display_order']) && $data['display_order'] !== '' && (int) $data['display_order'] > 0
            ? (int) $data['display_order']
            : null;

        $slug = ! empty($data['slug'])
            ? Str::slug($data['slug'])
            : (! empty($data['retreat_category_name']) ? Str::slug($data['retreat_category_name']) : null);

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = RetreatCategoryEntity::create(
            code: ! empty($data['code']) ? $data['code'] : null,
            retreat_category_name: isset($data['retreat_category_name']) ? $data['retreat_category_name'] : null,
            display_order: $displayOrder,
            is_active: isset($data['is_active']) ? (int) $data['is_active'] : 1,
            created_by: $userId ? (int) $userId : null,
            updated_by: $userId ? (int) $userId : null,
            slug: $slug
        );

        return $this->service->create($entity);
    }
}
