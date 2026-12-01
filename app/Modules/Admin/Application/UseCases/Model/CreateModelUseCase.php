<?php

namespace App\Modules\Admin\Application\UseCases\Model;

use App\Modules\Admin\Application\Services\Model\ModelService;
use App\Modules\Admin\Domain\Entities\Model as ModelEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateModelUseCase
{
    protected ModelService $service;

    public function __construct(ModelService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ModelEntity
    {
        $entity = ModelEntity::create(
            code: (string) Str::uuid7(),
            model_name: isset($data['model_name']) ? $data['model_name'] : null,
            table_name: isset($data['table_name']) ? $data['table_name'] : null,
            display_name: isset($data['display_name']) ? $data['display_name'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
