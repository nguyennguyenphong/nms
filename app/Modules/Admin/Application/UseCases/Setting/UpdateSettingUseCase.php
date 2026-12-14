<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

class UpdateSettingUseCase extends BaseUseCase
{
    public function __construct(protected SettingService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): SettingEntity
    {
        $existing = $this->service->findById($id);
        $entity = SettingEntity::update(
            id: $existing->getId(),
            keyName: isset($data['key_name']) ? (string) $data['key_name'] : $existing->getKeyName(),
            value: isset($data['value']) ? (string) $data['value'] : $existing->getValue(),
            type: isset($data['type']) ? (string) $data['type'] : $existing->getType(),
            groupName: isset($data['group_name']) ? (string) $data['group_name'] : $existing->getGroupName(),
            description: isset($data['description']) ? (string) $data['description'] : $existing->getDescription(),
            isEncrypted: isset($data['is_encrypted']) ? (bool) $data['is_encrypted'] : $existing->getIsEncrypted(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
