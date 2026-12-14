<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;

class UpdateModelUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): ModelEntity
    {
        $existing = $this->service->findById($id);
        $entity = ModelEntity::update(
            id: $existing->getId(),
            modelName: isset($data['model_name']) ? (string) $data['model_name'] : $existing->getModelName(),
            tableName: isset($data['table_name']) ? (string) $data['table_name'] : $existing->getTableName(),
            displayName: isset($data['display_name']) ? (string) $data['display_name'] : $existing->getDisplayName(),
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
