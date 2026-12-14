<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

class CreateSettingUseCase extends BaseUseCase
{
    public function __construct(protected SettingService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): SettingEntity
    {
        $authId = $this->resolveAuthId();

        $entity = SettingEntity::create(
            keyName: isset($data['key_name']) ? (string) $data['key_name'] : null,
            value: isset($data['value']) ? (string) $data['value'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            groupName: isset($data['group_name']) ? (string) $data['group_name'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            isEncrypted: isset($data['is_encrypted']) ? (bool) $data['is_encrypted'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
