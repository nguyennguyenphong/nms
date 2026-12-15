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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TempleInfoService extends BaseService
{
    public const CACHE_KEY = 'admin_temple_info_settings';

    public function __construct(
        protected TempleInfoRepositoryInterface $repository,
        private readonly TempleInfoMediaHelper $mediaHelper,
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
                foundingYear: $dto->foundingYear,
                description: $dto->description,
                history: $dto->history,
                openHours: $dto->openHours,
                closeHours: $dto->closeHours,
                phone: $dto->phone,
                email: $dto->email,
                logo: $dto->logo,
                slogan: $dto->slogan,
                contactPerson: $dto->contactPerson,
                facebookUrl: $dto->facebookUrl,
                youtubeUrl: $dto->youtubeUrl,
                tiktokUrl: $dto->tiktokUrl,
                zaloUrl: $dto->zaloUrl,
                mapEmbedded: $dto->mapEmbedded,
                mapLatitude: $dto->mapLatitude,
                mapLongitude: $dto->mapLongitude,
                futureDirectionTitle: $dto->futureDirectionTitle,
                orientationContent: $dto->orientationContent,
                orientationSlogan: $dto->orientationSlogan,
                bankAccountName: $dto->bankAccountName,
                bankAccountNumber: $dto->bankAccountNumber,
                bankName: $dto->bankName,
                taxCode: $dto->taxCode,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy
            );

            $created = $this->repository->create($entity);

            DB::afterCommit(static function (): void {
                Cache::forget(self::CACHE_KEY);
            });

            $this->mediaHelper->dispatchLogoSync(
                modelId: $created->getId(),
                logo: $created->getLogo(),
                history: $created->getHistory(),
                actorId: $dto->createdBy,
                name: $created->getName(),
            );

            return $created;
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
            $logoPath = $this->mediaHelper->resolveMediaField(
                $existingEntity->getLogo(),
                $dto->logo,
                $dto->removeLogo,
            );

            $entity = TempleInfoEntity::update(
                id: $existingEntity->getId(),
                slug: $dto->slug,
                name: $dto->name,
                address: $dto->address,
                foundingYear: $dto->foundingYear,
                description: $dto->description,
                history: $dto->history,
                openHours: $dto->openHours,
                closeHours: $dto->closeHours,
                phone: $dto->phone,
                email: $dto->email,
                logo: $logoPath,
                slogan: $dto->slogan,
                contactPerson: $dto->contactPerson,
                facebookUrl: $dto->facebookUrl,
                youtubeUrl: $dto->youtubeUrl,
                tiktokUrl: $dto->tiktokUrl,
                zaloUrl: $dto->zaloUrl,
                mapEmbedded: $dto->mapEmbedded,
                mapLatitude: $dto->mapLatitude,
                mapLongitude: $dto->mapLongitude,
                futureDirectionTitle: $dto->futureDirectionTitle,
                orientationContent: $dto->orientationContent,
                orientationSlogan: $dto->orientationSlogan,
                bankAccountName: $dto->bankAccountName,
                bankAccountNumber: $dto->bankAccountNumber,
                bankName: $dto->bankName,
                taxCode: $dto->taxCode,
                version: $dto->version,
                updatedBy: $dto->updatedBy
            );

            $updated = $this->repository->update($entity);

            DB::afterCommit(static function (): void {
                Cache::forget(self::CACHE_KEY);
            });

            $this->mediaHelper->dispatchLogoSync(
                modelId: $updated->getId(),
                logo: $logoPath,
                history: $dto->history,
                actorId: $dto->updatedBy,
                name: $dto->name,
            );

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

    private function hasChanges(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        $logoPath = $this->normalizeLogoPath($dto->logo);
        $existingLogoPath = $this->normalizeLogoPath($entity->getLogo());

        return $dto->removeLogo
            || $existingLogoPath !== $logoPath
            || $this->hasBasicInfoChanged($entity, $dto)
            || $this->hasContactAndSocialChanged($entity, $dto)
            || $this->hasOrientationAndBankChanged($entity, $dto);
    }

    private function hasBasicInfoChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getName() !== $dto->name
            || $entity->getSlug() !== $dto->slug
            || $entity->getAddress() !== $dto->address
            || $entity->getFoundingYear() !== $dto->foundingYear
            || $entity->getDescription() !== $dto->description
            || $entity->getHistory() !== $dto->history
            || $entity->getOpenHours() !== $dto->openHours
            || $entity->getCloseHours() !== $dto->closeHours
            || $entity->getSlogan() !== $dto->slogan
            || $entity->getMapEmbedded() !== $dto->mapEmbedded
            || $entity->getMapLatitude() !== $dto->mapLatitude
            || $entity->getMapLongitude() !== $dto->mapLongitude;
    }

    private function hasContactAndSocialChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getPhone() !== $dto->phone
            || $entity->getEmail() !== $dto->email
            || $entity->getContactPerson() !== $dto->contactPerson
            || $entity->getFacebookUrl() !== $dto->facebookUrl
            || $entity->getYoutubeUrl() !== $dto->youtubeUrl
            || $entity->getTikTokUrl() !== $dto->tiktokUrl
            || $entity->getZaloUrl() !== $dto->zaloUrl;
    }

    private function hasOrientationAndBankChanged(TempleInfoEntity $entity, TempleInfoDTO $dto): bool
    {
        return $entity->getFutureDirectionTitle() !== $dto->futureDirectionTitle
            || $entity->getOrientationContent() !== $dto->orientationContent
            || $entity->getOrientationSlogan() !== $dto->orientationSlogan
            || $entity->getBankAccountName() !== $dto->bankAccountName
            || $entity->getBankAccountNumber() !== $dto->bankAccountNumber
            || $entity->getBankName() !== $dto->bankName
            || $entity->getTaxCode() !== $dto->taxCode;
    }
}
