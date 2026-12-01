<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use Illuminate\Support\Facades\Auth;

class CreateDharmaVoiceUseCase
{
    protected DharmaVoiceService $service;

    public function __construct(DharmaVoiceService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): DharmaVoiceEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $hasAccount = isset($data['has_account'])
            ? in_array($data['has_account'], [1, '1', true, 'true'], true)
            : (! empty($data['monastic_id']));
        $monasticId = ($hasAccount && ! empty($data['monastic_id'])) ? (int) $data['monastic_id'] : null;
        $monasticName = (! $hasAccount && ! empty($data['monastic_name'])) ? trim((string) $data['monastic_name']) : null;

        $entity = DharmaVoiceEntity::create(
            code: ! empty($data['code']) ? $data['code'] : null,
            category_id: (int) ($data['category_id'] ?? 0),
            monastic_id: $monasticId,
            title: $data['title'] ?? '',
            slug: ! empty($data['slug']) ? $data['slug'] : null,
            description: $data['description'] ?? null,
            content: $data['content'] ?? null,
            type: $data['type'] ?? 'video',
            media_url: ! empty($data['media_url']) ? $data['media_url'] : null,
            duration: isset($data['duration']) && $data['duration'] !== '' ? (int) $data['duration'] : null,
            is_featured: isset($data['is_featured']) ? (int) $data['is_featured'] : 0,
            status: $data['status'] ?? 'published',
            thumbnail: $data['thumbnail'] ?? null,
            created_by: $userId ? (int) $userId : null,
            updated_by: $userId ? (int) $userId : null,
            version: 1,
            monastic_name: $monasticName
        );

        return $this->service->create($entity);
    }
}
