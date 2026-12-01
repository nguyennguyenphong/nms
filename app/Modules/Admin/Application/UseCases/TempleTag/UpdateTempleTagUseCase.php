<?php

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use Illuminate\Support\Facades\Auth;

class UpdateTempleTagUseCase
{
    protected TempleTagService $service;

    public function __construct(TempleTagService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): TempleTagEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = TempleTagEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            name: isset($data['name']) ? $data['name'] : $existing->getName(),
            slug: isset($data['slug']) ? $data['slug'] : $existing->getSlug(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
