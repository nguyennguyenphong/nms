<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class UpdateContentRevisionUseCase extends BaseUseCase
{
    public function __construct(protected ContentRevisionService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): ContentRevisionEntity
    {
        $existing = $this->service->findById($id);
        $entity = ContentRevisionEntity::update(
            id: $existing->getId(),
            revisionableType: isset($data['revisionable_type']) ? (string) $data['revisionable_type'] : $existing->getRevisionableType(),
            revisionableId: isset($data['revisionable_id']) ? (int) $data['revisionable_id'] : $existing->getRevisionableId(),
            versionNumber: isset($data['version_number']) ? (int) $data['version_number'] : $existing->getVersionNumber(),
            snapshot: isset($data['snapshot']) ? (array) $data['snapshot'] : $existing->getSnapshot(),
            changeSummary: isset($data['change_summary']) ? (string) $data['change_summary'] : $existing->getChangeSummary()
        );

        return $this->service->update($entity);
    }
}
