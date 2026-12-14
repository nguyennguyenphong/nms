<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\RetreatCategory;

use App\Modules\Admin\Application\Services\RetreatCategory\RetreatCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\RetreatCategory as RetreatCategoryEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateRetreatCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected RetreatCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): RetreatCategoryEntity
    {
        $displayOrder = isset($data['display_order']) && $data['display_order'] !== '' && (int) $data['display_order'] > 0
            ? (int) $data['display_order']
            : null;

        $slug = ! empty($data['slug'])
            ? Str::slug((string) $data['slug'])
            : (! empty($data['retreat_category_name']) ? Str::slug((string) $data['retreat_category_name']) : null);

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = RetreatCategoryEntity::create(
            retreatCategoryName: (string) ($data['retreat_category_name'] ?? ''),
            options: [
                'display_order' => $displayOrder ?? 0,
                'is_active' => filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'created_by' => $userId ? (int) $userId : null,
                'updated_by' => $userId ? (int) $userId : null,
                'slug' => $slug,
                'description' => isset($data['description']) ? (string) $data['description'] : null,
            ],
        );

        return $this->service->create($entity);
    }
}
