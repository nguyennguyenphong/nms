<?php

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class UpdateContentRevisionUseCase
{
    protected ContentRevisionService $service;

    public function __construct(ContentRevisionService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): ContentRevisionEntity
    {
        $existing = $this->service->findById($id);
        $entity = ContentRevisionEntity::update(
            id: $existing->getId(),
            revisionable_type: isset($data['revisionable_type']) ? $data['revisionable_type'] : $existing->getRevisionableType(),
            revisionable_id: isset($data['revisionable_id']) ? $data['revisionable_id'] : $existing->getRevisionableId(),
            version_number: isset($data['version_number']) ? $data['version_number'] : $existing->getVersionNumber(),
            snapshot: isset($data['snapshot']) ? $data['snapshot'] : $existing->getSnapshot(),
            change_summary: isset($data['change_summary']) ? $data['change_summary'] : $existing->getChangeSummary()
        );

        return $this->service->update($entity);
    }
}
