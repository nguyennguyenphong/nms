<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleInfo;

use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TempleInfoService extends BaseService
{
    private const STORAGE_PREFIX = 'storage/';

    public function __construct(
        protected TempleInfoRepositoryInterface $repository
    ) {}

    /**
     * Get the single unique temple information configuration.
     */
    public function get(): ?TempleInfoEntity
    {
        return $this->repository->get();
    }

    /**
     * Initialize the single temple configuration.
     *
     * @throws BusinessException
     */
    public function create(TempleInfoDTO $dto): TempleInfoEntity
    {
        return $this->transaction(function () use ($dto): TempleInfoEntity {
            // Business Rule: Restrict creation if the system record has already been initialized
            if ($this->repository->hasRecord()) {
                throw new BusinessException('Temple information record already exists. Use update instead.');
            }

            $entity = TempleInfoEntity::create(
                slug: $dto->slug,
                name: $dto->name,
                address: $dto->address,
                founding_year: $dto->founding_year,
                description: $dto->description,
                history: $dto->history,
                open_hours: $dto->open_hours,
                close_hours: $dto->close_hours,
                phone: $dto->phone,
                email: $dto->email,
                logo: $dto->logo,
                slogan: $dto->slogan,
                contact_person: $dto->contact_person,
                facebook_url: $dto->facebook_url,
                youtube_url: $dto->youtube_url,
                tiktok_url: $dto->tiktok_url,
                zalo_url: $dto->zalo_url,
                map_embedded: $dto->map_embedded,
                map_latitude: $dto->map_latitude,
                map_longitude: $dto->map_longitude,
                future_direction_title: $dto->future_direction_title,
                orientation_content: $dto->orientation_content,
                orientation_slogan: $dto->orientation_slogan,
                bank_account_name: $dto->bank_account_name,
                bank_account_number: $dto->bank_account_number,
                bank_name: $dto->bank_name,
                tax_code: $dto->tax_code,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    /**
     * Update the single temple configuration.
     *
     * @throws NotFoundException
     */
    public function update(TempleInfoDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingEntity = $this->repository->get();

            if (! $existingEntity) {
                throw new NotFoundException('Temple information configuration record not found. Please initialize first.');
            }

            if (! $this->hasChanges($existingEntity, $dto)) {
                return new UpdateResult($existingEntity, false);
            }

            $oldLogoPath = $existingEntity->getLogo();
            $logoPath = $this->normalizeLogoPath($dto->logo);

            $entity = TempleInfoEntity::update(
                id: $existingEntity->getId(),
                slug: $dto->slug,
                name: $dto->name,
                address: $dto->address,
                founding_year: $dto->founding_year,
                description: $dto->description,
                history: $dto->history,
                open_hours: $dto->open_hours,
                close_hours: $dto->close_hours,
                phone: $dto->phone,
                email: $dto->email,
                logo: $logoPath,
                slogan: $dto->slogan,
                contact_person: $dto->contact_person,
                facebook_url: $dto->facebook_url,
                youtube_url: $dto->youtube_url,
                tiktok_url: $dto->tiktok_url,
                zalo_url: $dto->zalo_url,
                map_embedded: $dto->map_embedded,
                map_latitude: $dto->map_latitude,
                map_longitude: $dto->map_longitude,
                future_direction_title: $dto->future_direction_title,
                orientation_content: $dto->orientation_content,
                orientation_slogan: $dto->orientation_slogan,
                bank_account_name: $dto->bank_account_name,
                bank_account_number: $dto->bank_account_number,
                bank_name: $dto->bank_name,
                tax_code: $dto->tax_code,
                version: $dto->version,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);
            $this->scheduleOldLogoDeletion($oldLogoPath, $logoPath);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Check if the temple has contact information.
     */
    public function hasContactInformation(): bool
    {
        return $this->repository->hasContactInformation();
    }

    private function normalizeLogoPath(?string $logo): ?string
    {
        return ($logo !== null && $logo !== '') ? $logo : null;
    }

    private function scheduleOldLogoDeletion(?string $oldLogoPath, ?string $newLogoPath): void
    {
        if (! $oldLogoPath || $oldLogoPath === $newLogoPath) {
            return;
        }

        $oldStoragePath = ltrim(str_replace(self::STORAGE_PREFIX, '', $oldLogoPath), '/');

        DB::afterCommit(static function () use ($oldStoragePath): void {
            $disk = Storage::disk('public');
            if ($disk->exists($oldStoragePath)) {
                $disk->delete($oldStoragePath);
            }
        });
    }

    private function hasChanges(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        $logoPath = $this->normalizeLogoPath($dto->logo);
        $existingLogoPath = $this->normalizeLogoPath($entity->getLogo());

        return $existingLogoPath !== $logoPath
            || $this->hasBasicInfoChanged($entity, $dto)
            || $this->hasContactAndSocialChanged($entity, $dto)
            || $this->hasOrientationAndBankChanged($entity, $dto);
    }

    private function hasBasicInfoChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getName() !== $dto->name
            || $entity->getSlug() !== $dto->slug
            || $entity->getAddress() !== $dto->address
            || $entity->getFoundingYear() !== $dto->founding_year
            || $entity->getDescription() !== $dto->description
            || $entity->getHistory() !== $dto->history
            || $entity->getOpenHours() !== $dto->open_hours
            || $entity->getCloseHours() !== $dto->close_hours
            || $entity->getSlogan() !== $dto->slogan
            || $entity->getMapEmbedded() !== $dto->map_embedded
            || $entity->getMapLatitude() !== $dto->map_latitude
            || $entity->getMapLongitude() !== $dto->map_longitude;
    }

    private function hasContactAndSocialChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getPhone() !== $dto->phone
            || $entity->getEmail() !== $dto->email
            || $entity->getContactPerson() !== $dto->contact_person
            || $entity->getFacebookUrl() !== $dto->facebook_url
            || $entity->getYoutubeUrl() !== $dto->youtube_url
            || $entity->getTikTokUrl() !== $dto->tiktok_url
            || $entity->getZaloUrl() !== $dto->zalo_url;
    }

    private function hasOrientationAndBankChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getFutureDirectionTitle() !== $dto->future_direction_title
            || $entity->getOrientationContent() !== $dto->orientation_content
            || $entity->getOrientationSlogan() !== $dto->orientation_slogan
            || $entity->getBankAccountName() !== $dto->bank_account_name
            || $entity->getBankAccountNumber() !== $dto->bank_account_number
            || $entity->getBankName() !== $dto->bank_name
            || $entity->getTaxCode() !== $dto->tax_code;
    }
}
