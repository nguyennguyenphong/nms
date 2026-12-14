<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

class UpdateTempleTagUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleTagService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): TempleTagEntity
    {
        $existing = $this->service->findById($id);
        $entity = TempleTagEntity::update(
            id: $existing->getId(),
            name: isset($data['name']) ? (string) $data['name'] : $existing->getName(),
            slug: isset($data['slug']) ? (string) $data['slug'] : $existing->getSlug(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
