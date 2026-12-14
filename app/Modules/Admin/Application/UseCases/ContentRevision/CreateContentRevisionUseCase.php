<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class CreateContentRevisionUseCase extends BaseUseCase
{
    public function __construct(protected ContentRevisionService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): ContentRevisionEntity
    {
        $entity = ContentRevisionEntity::create(
            revisionableType: isset($data['revisionable_type']) ? (string) $data['revisionable_type'] : null,
            revisionableId: isset($data['revisionable_id']) ? (int) $data['revisionable_id'] : null,
            versionNumber: isset($data['version_number']) ? (int) $data['version_number'] : null,
            snapshot: isset($data['snapshot']) ? (array) $data['snapshot'] : null,
            changeSummary: isset($data['change_summary']) ? (string) $data['change_summary'] : null,
            createdBy: $this->resolveAuthId()
        );

        return $this->service->create($entity);
    }
}
