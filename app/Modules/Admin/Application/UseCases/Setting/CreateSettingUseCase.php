<?php

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;
use Illuminate\Support\Facades\Auth;

class CreateSettingUseCase
{
    protected SettingService $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): SettingEntity
    {
        $entity = SettingEntity::create(
            key_name: isset($data['key_name']) ? $data['key_name'] : null,
            value: isset($data['value']) ? $data['value'] : null,
            type: isset($data['type']) ? $data['type'] : null,
            group_name: isset($data['group_name']) ? $data['group_name'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            is_encrypted: isset($data['is_encrypted']) ? $data['is_encrypted'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
