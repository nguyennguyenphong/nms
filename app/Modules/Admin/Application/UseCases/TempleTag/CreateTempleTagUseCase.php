<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

class CreateTempleTagUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleTagService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleTagEntity
    {
        $authId = $this->resolveAuthId();

        $entity = TempleTagEntity::create(
            name: isset($data['name']) ? (string) $data['name'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
