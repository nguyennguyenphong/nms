<?php

namespace App\Modules\Admin\Application\Services\TempleInfo;

use App\Modules\Admin\Application\Contracts\Repositories\TempleInfoRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TempleInfoService
{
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
        return DB::transaction(function () use ($dto) {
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
     * Summary of update
     *
     * @return mixed|UpdateResult
     */
    public function update(TempleInfoDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingEntity = $this->repository->get();

            if (! $existingEntity) {
                throw new NotFoundException('Temple information configuration record not found. Please initialize first.');
            }

            if (! $this->hasChanges($existingEntity, $dto)) {
                return new UpdateResult($existingEntity, false);
            }

            $oldLogoPath = $existingEntity->getLogo();
            $logoPath = $dto->logo !== '' ? $dto->logo : null;

            $entity = TempleInfoEntity::update(
                id: $existingEntity->getId(),
                code: $dto->code,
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

            if ($oldLogoPath && $oldLogoPath !== $logoPath) {
                $oldStoragePath = ltrim(str_replace('storage/', '', $oldLogoPath), '/');

                DB::afterCommit(static function () use ($oldStoragePath): void {
                    $disk = Storage::disk('public');
                    if ($disk->exists($oldStoragePath)) {
                        $disk->delete($oldStoragePath);
                    }
                });
            }

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Summary of hasChanges
     */
    private function hasChanges(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        $logoPath = $dto->logo !== '' ? $dto->logo : null;
        $existingLogoPath = $entity->getLogo() !== '' ? $entity->getLogo() : null;

        return $existingLogoPath !== $logoPath
            || $entity->getName() !== $dto->name
            || $entity->getSlug() !== $dto->slug
            || $entity->getAddress() !== $dto->address
            || $entity->getFoundingYear() !== $dto->founding_year
            || $entity->getDescription() !== $dto->description
            || $entity->getHistory() !== $dto->history
            || $entity->getOpenHours() !== $dto->open_hours
            || $entity->getCloseHours() !== $dto->close_hours
            || $entity->getPhone() !== $dto->phone
            || $entity->getEmail() !== $dto->email
            || $entity->getSlogan() !== $dto->slogan
            || $entity->getFacebookUrl() !== $dto->facebook_url
            || $entity->getYoutubeUrl() !== $dto->youtube_url
            || $entity->getTikTokUrl() !== $dto->tiktok_url
            || $entity->getMapEmbedded() !== $dto->map_embedded
            || $entity->getMapLatitude() !== $dto->map_latitude
            || $entity->getMapLongitude() !== $dto->map_longitude
            || $entity->getFutureDirectionTitle() !== $dto->future_direction_title
            || $entity->getOrientationContent() !== $dto->orientation_content
            || $entity->getOrientationSlogan() !== $dto->orientation_slogan
            || $entity->getContactPerson() !== $dto->contact_person
            || $entity->getZaloUrl() !== $dto->zalo_url
            || $entity->getBankAccountName() !== $dto->bank_account_name
            || $entity->getBankAccountNumber() !== $dto->bank_account_number
            || $entity->getBankName() !== $dto->bank_name
            || $entity->getTaxCode() !== $dto->tax_code;
    }
}
