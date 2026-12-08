<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\Services\Tag\ModelTagSyncService;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use Carbon\Carbon;

class CharityActivityChangeDetector
{
    public function __construct(
        private readonly CharityActivityContentSettingHelper $contentSettingHelper,
        private readonly ModelTagSyncService $tagSyncService,
    ) {}

    public function hasChanges(CharityActivityEntity $existing, CharityActivityDTO $dto, string $slug): bool
    {
        return $this->hasCoreFieldsChanged($existing, $dto, $slug)
            || $this->hasScheduleOrTargetChanged($existing, $dto)
            || $this->hasMediaChanged($existing, $dto)
            || $this->contentSettingHelper->hasChanged($existing, $dto)
            || $this->tagSyncService->hasChanged($existing->getTags() ?? [], $dto->tags);
    }

    private function hasCoreFieldsChanged(CharityActivityEntity $existing, CharityActivityDTO $dto, string $slug): bool
    {
        $existingDesc = $existing->getDescription() !== null
            ? $this->normalizeText($existing->getDescription())
            : '';
        $dtoDesc = $dto->description !== null
            ? $this->normalizeText($dto->description)
            : '';

        return $existing->getFundId() !== $dto->fund_id
            || trim((string) $existing->getTitle()) !== trim((string) $dto->title)
            || $existing->getSlug() !== $slug
            || $existingDesc !== $dtoDesc
            || $this->normalizeText($existing->getContent()) !== $this->normalizeText($dto->content)
            || $existing->getStatus() !== $dto->status
            || trim((string) $existing->getType()) !== trim((string) $dto->type)
            || trim((string) $existing->getAddress()) !== trim((string) $dto->address);
    }

    private function hasScheduleOrTargetChanged(CharityActivityEntity $existing, CharityActivityDTO $dto): bool
    {
        $existingStart = $existing->getStartDate() ? Carbon::parse($existing->getStartDate())->format('d-m-Y') : null;
        $dtoStart = $dto->start_date ? Carbon::parse($dto->start_date)->format('d-m-Y') : null;
        if ($existingStart !== $dtoStart) {
            return true;
        }

        $existingEnd = $existing->getEndDate() ? Carbon::parse($existing->getEndDate())->format('d-m-Y') : null;
        $dtoEnd = $dto->end_date ? Carbon::parse($dto->end_date)->format('d-m-Y') : null;
        if ($existingEnd !== $dtoEnd) {
            return true;
        }

        $existingTarget = $existing->getTargetAmount() !== null ? (float) $existing->getTargetAmount() : null;
        $dtoTarget = $dto->target_amount !== null ? (float) $dto->target_amount : null;

        if ($existingTarget === null && $dtoTarget === null) {
            return false;
        }

        if ($existingTarget === null || $dtoTarget === null) {
            return true;
        }

        return abs($existingTarget - $dtoTarget) > 0.0001;
    }

    private function hasMediaChanged(CharityActivityEntity $existing, CharityActivityDTO $dto): bool
    {
        return ($dto->remove_thumbnail && ! empty($existing->getThumbnail()))
            || ($dto->remove_banner && ! empty($existing->getBanner()))
            || ($dto->thumbnail !== null && $dto->thumbnail !== $existing->getThumbnail())
            || ($dto->banner !== null && $dto->banner !== $existing->getBanner());
    }

    private function normalizeText(string $value): string
    {
        return str_replace(["\r\n", "\r"], "\n", trim($value));
    }
}
