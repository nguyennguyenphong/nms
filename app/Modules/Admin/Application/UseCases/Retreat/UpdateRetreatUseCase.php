<?php

namespace App\Modules\Admin\Application\UseCases\Retreat;

use App\Models\TempleRetreat;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Retreat\RetreatService;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateRetreatUseCase
{
    public function __construct(
        protected readonly RetreatService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $existing = $this->service->findByCode($code);
        if (! $existing) {
            throw new NotFoundException('Retreat not found.');
        }

        $expectedVersion = isset($data['version']) && $data['version'] !== '' ? (int) $data['version'] : $existing->getVersion();
        if ($expectedVersion !== null && $existing->getVersion() !== null && $existing->getVersion() !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
        }

        $retreatCategoryId = isset($data['retreat_category_id']) ? (int) $data['retreat_category_id'] : $existing->getRetreatCategoryId();
        $retreatName = isset($data['retreat_name']) ? trim($data['retreat_name']) : $existing->getRetreatName();
        $nameChanged = trim($existing->getRetreatName()) !== $retreatName;
        $slugManuallyChanged = ! empty($data['slug']) && Str::slug($data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            $slug = Str::slug($data['slug']);
        } elseif ($nameChanged || empty($data['slug'])) {
            $modelInstance = TempleRetreat::where('code', $existing->getCode())->first();
            if ($modelInstance) {
                $slug = generate_unique_slug($modelInstance, $retreatName);
            } else {
                $slug = Str::slug($retreatName);
            }
        } else {
            $slug = $existing->getSlug();
        }
        $description = array_key_exists('description', $data) ? $data['description'] : $existing->getDescription();
        $content = isset($data['content']) ? $data['content'] : $existing->getContent();
        $startTime = isset($data['start_time']) ? Carbon::parse($data['start_time']) : $existing->getStartTime();
        $endTime = isset($data['end_time']) ? Carbon::parse($data['end_time']) : $existing->getEndTime();
        $maxParticipants = array_key_exists('max_participants', $data) ? ($data['max_participants'] !== null ? (int) $data['max_participants'] : null) : $existing->getMaxParticipants();
        $currentParticipants = array_key_exists('current_participants', $data) ? ($data['current_participants'] !== null ? (int) $data['current_participants'] : 0) : $existing->getCurrentParticipants();
        $feeAmount = isset($data['fee_amount']) ? (float) $data['fee_amount'] : $existing->getFeeAmount();
        $status = isset($data['status']) ? $data['status'] : $existing->getStatus();
        $thumbnail = array_key_exists('thumbnail', $data) ? $data['thumbnail'] : $existing->getThumbnail();
        $banner = array_key_exists('banner', $data) ? $data['banner'] : $existing->getBanner();
        $avatar = array_key_exists('avatar', $data) ? $data['avatar'] : $existing->getAvatar();

        $isDirty = (int) $existing->getRetreatCategoryId() !== $retreatCategoryId
            || trim($existing->getRetreatName()) !== $retreatName
            || (string) $existing->getSlug() !== (string) $slug
            || (string) $existing->getDescription() !== (string) $description
            || (string) $existing->getContent() !== (string) $content
            || $existing->getStartTime()?->toDateTimeString() !== $startTime?->toDateTimeString()
            || $existing->getEndTime()?->toDateTimeString() !== $endTime?->toDateTimeString()
            || (int) $existing->getMaxParticipants() !== (int) $maxParticipants
            || (int) $existing->getCurrentParticipants() !== (int) $currentParticipants
            || (float) $existing->getFeeAmount() !== (float) $feeAmount
            || (string) $existing->getStatus() !== (string) $status
            || (string) $existing->getThumbnail() !== (string) $thumbnail
            || (string) $existing->getBanner() !== (string) $banner
            || (string) $existing->getAvatar() !== (string) $avatar;

        if (! $isDirty) {
            return new UpdateResult($existing, false);
        }

        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $entity = RetreatEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            retreat_category_id: $retreatCategoryId,
            retreat_name: $retreatName,
            slug: $slug,
            description: $description,
            content: $content,
            start_time: $startTime,
            end_time: $endTime,
            max_participants: $maxParticipants,
            current_participants: $currentParticipants,
            fee_amount: $feeAmount,
            status: $status,
            thumbnail: $thumbnail,
            banner: $banner,
            avatar: $avatar,
            updated_by: $userId ? (int) $userId : null,
            version: $expectedVersion
        );

        $updated = $this->service->update($entity);

        return new UpdateResult($updated, true);
    }
}
