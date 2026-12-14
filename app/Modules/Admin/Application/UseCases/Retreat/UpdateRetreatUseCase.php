<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Models\TempleRetreat;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateRetreatUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly RetreatService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $existing = $this->service->findById($id);
        if (! $existing) {
            throw new NotFoundException('Retreat not found.');
        }

        $expectedVersion = isset($data['version']) && $data['version'] !== ''
            ? (int) $data['version']
            : $existing->getVersion();

        if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $resolved = $this->resolveAttributes($existing, $data);

        if (! $this->hasChanges($existing, $resolved)) {
            return new UpdateResult($existing, false);
        }

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = RetreatEntity::update(
            id: $existing->getId(),
            retreatCategoryId: $resolved['retreat_category_id'],
            retreatName: $resolved['retreat_name'],
            slug: $resolved['slug'],
            description: $resolved['description'],
            content: $resolved['content'],
            startTime: $resolved['start_time'],
            endTime: $resolved['end_time'],
            maxParticipants: $resolved['max_participants'],
            currentParticipants: $resolved['current_participants'],
            feeAmount: $resolved['fee_amount'],
            status: $resolved['status'],
            thumbnail: $resolved['thumbnail'],
            banner: $resolved['banner'],
            avatar: $resolved['avatar'],
            updatedBy: $userId ? (int) $userId : null,
            version: $expectedVersion
        );

        return new UpdateResult($this->service->update($entity), true);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function resolveAttributes(RetreatEntity $existing, array $data): array
    {
        $retreatName = isset($data['retreat_name']) ? trim((string) $data['retreat_name']) : $existing->getRetreatName();

        return [
            'retreat_category_id' => isset($data['retreat_category_id']) ? (int) $data['retreat_category_id'] : $existing->getRetreatCategoryId(),
            'retreat_name' => $retreatName,
            'slug' => $this->resolveSlugForUpdate($existing, $retreatName, $data),
            'description' => array_key_exists('description', $data) ? ($data['description'] !== null ? (string) $data['description'] : null) : $existing->getDescription(),
            'content' => isset($data['content']) ? (string) $data['content'] : $existing->getContent(),
            'start_time' => isset($data['start_time']) ? Carbon::parse($data['start_time']) : $existing->getStartTime(),
            'end_time' => isset($data['end_time']) ? Carbon::parse($data['end_time']) : $existing->getEndTime(),
            'max_participants' => array_key_exists('max_participants', $data)
                ? ($data['max_participants'] !== null && $data['max_participants'] !== '' ? (int) $data['max_participants'] : null)
                : $existing->getMaxParticipants(),
            'current_participants' => array_key_exists('current_participants', $data)
                ? ($data['current_participants'] !== null ? (int) $data['current_participants'] : 0)
                : $existing->getCurrentParticipants(),
            'fee_amount' => isset($data['fee_amount']) ? (float) $data['fee_amount'] : $existing->getFeeAmount(),
            'status' => isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            'thumbnail' => array_key_exists('thumbnail', $data) ? ($data['thumbnail'] !== null ? (string) $data['thumbnail'] : null) : $existing->getThumbnail(),
            'banner' => array_key_exists('banner', $data) ? ($data['banner'] !== null ? (string) $data['banner'] : null) : $existing->getBanner(),
            'avatar' => array_key_exists('avatar', $data) ? ($data['avatar'] !== null ? (string) $data['avatar'] : null) : $existing->getAvatar(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveSlugForUpdate(RetreatEntity $existing, string $retreatName, array $data): string
    {
        $nameChanged = trim($existing->getRetreatName()) !== $retreatName;
        $slugManuallyChanged = ! empty($data['slug']) && Str::slug((string) $data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return Str::slug((string) $data['slug']);
        }

        if ($nameChanged || empty($data['slug'])) {
            $modelInstance = TempleRetreat::query()->where('id', $existing->getId())->first();

            return $modelInstance
                ? generateSlug($modelInstance, $retreatName)
                : Str::slug($retreatName);
        }

        return $existing->getSlug();
    }

    /**
     * @param  array<string, mixed>  $resolved
     */
    private function hasChanges(RetreatEntity $existing, array $resolved): bool
    {
        return (int) $existing->getRetreatCategoryId() !== $resolved['retreat_category_id']
            || trim($existing->getRetreatName()) !== $resolved['retreat_name']
            || (string) $existing->getSlug() !== (string) $resolved['slug']
            || (string) $existing->getDescription() !== (string) $resolved['description']
            || (string) $existing->getContent() !== (string) $resolved['content']
            || $existing->getStartTime()?->toDateTimeString() !== $resolved['start_time']?->toDateTimeString()
            || $existing->getEndTime()?->toDateTimeString() !== $resolved['end_time']?->toDateTimeString()
            || $existing->getMaxParticipants() !== $resolved['max_participants']
            || (int) $existing->getCurrentParticipants() !== (int) $resolved['current_participants']
            || (float) $existing->getFeeAmount() !== (float) $resolved['fee_amount']
            || (string) $existing->getStatus() !== (string) $resolved['status']
            || (string) $existing->getThumbnail() !== (string) $resolved['thumbnail']
            || (string) $existing->getBanner() !== (string) $resolved['banner']
            || (string) $existing->getAvatar() !== (string) $resolved['avatar'];
    }
}
