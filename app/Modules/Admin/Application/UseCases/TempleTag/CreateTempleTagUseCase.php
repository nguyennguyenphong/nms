<?php

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateTempleTagUseCase
{
    protected TempleTagService $service;

    public function __construct(TempleTagService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleTagEntity
    {
        $entity = TempleTagEntity::create(
            code: (string) Str::uuid7(),
            name: isset($data['name']) ? $data['name'] : null,
            slug: isset($data['slug']) ? $data['slug'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
