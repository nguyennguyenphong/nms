<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;

class CreateModelUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ModelEntity
    {
        $authId = $this->resolveAuthId();

        $entity = ModelEntity::create(
            modelName: isset($data['model_name']) ? (string) $data['model_name'] : null,
            tableName: isset($data['table_name']) ? (string) $data['table_name'] : null,
            displayName: isset($data['display_name']) ? (string) $data['display_name'] : null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
