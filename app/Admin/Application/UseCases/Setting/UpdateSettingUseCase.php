<?php

namespace App\Admin\Application\UseCases\Setting;

use App\Admin\Domain\Entities\Setting as SettingEntity;
use App\Admin\Services\Setting\SettingService;
use Illuminate\Support\Facades\Auth;

class UpdateSettingUseCase
{
    protected SettingService $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id, array $data): SettingEntity
    {
        $existing = $this->service->findById($id);
        $entity = SettingEntity::update(
            id: $existing->getId(),
            key_name: isset($data['key_name']) ? $data['key_name'] : $existing->getKeyName(),
            value: isset($data['value']) ? $data['value'] : $existing->getValue(),
            type: isset($data['type']) ? $data['type'] : $existing->getType(),
            group_name: isset($data['group_name']) ? $data['group_name'] : $existing->getGroupName(),
            description: isset($data['description']) ? $data['description'] : $existing->getDescription(),
            is_encrypted: isset($data['is_encrypted']) ? $data['is_encrypted'] : $existing->getIsEncrypted(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
