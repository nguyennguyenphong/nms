<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Models\DharmaVoice;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateDharmaVoiceUseCase
{
    protected DharmaVoiceService $service;

    public function __construct(DharmaVoiceService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UpdateResult
    {
        $existing = $this->service->findByCode($code);
        if (! $existing) {
            throw new NotFoundException('Dharma voice not found.');
        }

        $expectedVersion = isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : $existing->getVersion();
        if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $categoryId = isset($data['category_id']) ? (int) $data['category_id'] : $existing->getCategoryId();

        $hasAccount = isset($data['has_account'])
            ? in_array($data['has_account'], [1, '1', true, 'true'], true)
            : null;
        if ($hasAccount === true) {
            $monasticId = ! empty($data['monastic_id']) ? (int) $data['monastic_id'] : null;
            $monasticName = null;
        } elseif ($hasAccount === false) {
            $monasticId = null;
            $monasticName = array_key_exists('monastic_name', $data) ? (empty($data['monastic_name']) ? null : trim((string) $data['monastic_name'])) : null;
        } else {
            $monasticId = array_key_exists('monastic_id', $data)
                ? (empty($data['monastic_id']) ? null : (int) $data['monastic_id'])
                : $existing->getMonasticId();
            $monasticName = array_key_exists('monastic_name', $data)
                ? (empty($data['monastic_name']) ? null : trim((string) $data['monastic_name']))
                : $existing->getMonasticName();
        }

        $title = isset($data['title']) ? trim($data['title']) : $existing->getTitle();
        $titleChanged = trim($existing->getTitle()) !== $title;
        $slugManuallyChanged = ! empty($data['slug']) && Str::slug($data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            $slug = Str::slug($data['slug']);
        } elseif ($titleChanged) {
            $modelInstance = DharmaVoice::where('code', $existing->getCode())->first();
            if ($modelInstance) {
                $slug = generate_unique_slug($modelInstance, $title);
            } else {
                $slug = Str::slug($title);
            }
        } else {
            $slug = $existing->getSlug();
        }

        $description = array_key_exists('description', $data) ? $data['description'] : $existing->getDescription();
        $content = array_key_exists('content', $data) ? $data['content'] : $existing->getContent();
        $type = $data['type'] ?? $existing->getType();
        $mediaUrl = array_key_exists('media_url', $data) ? $data['media_url'] : $existing->getMediaUrl();
        $duration = array_key_exists('duration', $data)
            ? (empty($data['duration']) ? null : (int) $data['duration'])
            : $existing->getDuration();
        $isFeatured = isset($data['is_featured']) ? (int) $data['is_featured'] : $existing->getIsFeatured();
        $status = $data['status'] ?? $existing->getStatus();
        $thumbnail = array_key_exists('thumbnail', $data) ? $data['thumbnail'] : $existing->getThumbnail();

        $isDirty = (int) $existing->getCategoryId() !== $categoryId
            || $existing->getMonasticId() !== $monasticId
            || (string) $existing->getMonasticName() !== (string) $monasticName
            || trim($existing->getTitle()) !== $title
            || (string) $existing->getSlug() !== (string) $slug
            || (string) $existing->getDescription() !== (string) $description
            || (string) $existing->getContent() !== (string) $content
            || (string) $existing->getType() !== (string) $type
            || (string) $existing->getMediaUrl() !== (string) $mediaUrl
            || $existing->getDuration() !== $duration
            || (int) $existing->getIsFeatured() !== (int) $isFeatured
            || (string) $existing->getStatus() !== (string) $status
            || (string) $existing->getThumbnail() !== (string) $thumbnail;

        if (! $isDirty) {
            return new UpdateResult($existing, false);
        }

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = DharmaVoiceEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            category_id: $categoryId,
            monastic_id: $monasticId,
            title: $title,
            slug: $slug,
            description: $description,
            content: $content,
            type: $type,
            media_url: $mediaUrl,
            duration: $duration,
            is_featured: $isFeatured,
            status: $status,
            thumbnail: $thumbnail,
            updated_by: $userId ? (int) $userId : null,
            version: $expectedVersion,
            monastic_name: $monasticName
        );

        $updated = $this->service->update($entity);

        return new UpdateResult($updated, true);
    }
}
