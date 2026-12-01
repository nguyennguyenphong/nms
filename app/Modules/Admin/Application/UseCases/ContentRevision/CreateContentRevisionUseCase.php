<?php

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use Illuminate\Support\Facades\Auth;

class CreateContentRevisionUseCase
{
    protected ContentRevisionService $service;

    public function __construct(ContentRevisionService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): ContentRevisionEntity
    {
        $entity = ContentRevisionEntity::create(
            revisionable_type: isset($data['revisionable_type']) ? $data['revisionable_type'] : null,
            revisionable_id: isset($data['revisionable_id']) ? $data['revisionable_id'] : null,
            version_number: isset($data['version_number']) ? $data['version_number'] : null,
            snapshot: isset($data['snapshot']) ? $data['snapshot'] : null,
            change_summary: isset($data['change_summary']) ? $data['change_summary'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
