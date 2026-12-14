<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleInfo;

use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleInfoViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $address,
        public readonly ?int $foundingYear,
        public readonly ?string $description,
        public readonly ?string $history,
        public readonly ?string $openHours,
        public readonly ?string $closeHours,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?string $logo,
        public readonly string $slogan,
        public readonly ?string $contactPerson,
        public readonly ?string $facebookUrl,
        public readonly ?string $youtubeUrl,
        public readonly ?string $tiktokUrl,
        public readonly ?string $zaloUrl,
        public readonly ?string $mapEmbedded,
        public readonly ?float $mapLongitude,
        public readonly ?float $mapLatitude,
        public readonly ?string $futureDirectionTitle,
        public readonly ?string $orientationContent,
        public readonly ?string $orientationSlogan,
        public readonly ?string $bankAccountName,
        public readonly ?string $bankAccountNumber,
        public readonly ?string $bankName,
        public readonly ?string $taxCode,
        public readonly int $version,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(TempleInfoEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            name: $entity->getName(),
            address: $entity->getAddress(),
            foundingYear: $entity->getFoundingYear(),
            description: $entity->getDescription(),
            history: $entity->getHistory(),
            openHours: $entity->getOpenHours(),
            closeHours: $entity->getCloseHours(),
            phone: $entity->getPhone(),
            email: $entity->getEmail(),
            logo: $entity->getLogo(),
            slogan: $entity->getSlogan(),
            contactPerson: $entity->getContactPerson(),
            facebookUrl: $entity->getFacebookUrl(),
            youtubeUrl: $entity->getYoutubeUrl(),
            tiktokUrl: $entity->getTikTokUrl(),
            zaloUrl: $entity->getZaloUrl(),
            mapEmbedded: $entity->getMapEmbedded(),
            mapLongitude: $entity->getMapLongitude(),
            mapLatitude: $entity->getMapLatitude(),
            futureDirectionTitle: $entity->getFutureDirectionTitle(),
            orientationContent: $entity->getOrientationContent(),
            orientationSlogan: $entity->getOrientationSlogan(),
            bankAccountName: $entity->getBankAccountName(),
            bankAccountNumber: $entity->getBankAccountNumber(),
            bankName: $entity->getBankName(),
            taxCode: $entity->getTaxCode(),
            version: $entity->getVersion(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'founding_year' => $this->foundingYear,
            'description' => $this->description,
            'history' => $this->history,
            'open_hours' => $this->openHours,
            'close_hours' => $this->closeHours,
            'phone' => $this->phone,
            'email' => $this->email,
            'logo' => $this->logo,
            'slogan' => $this->slogan,
            'contact_person' => $this->contactPerson,
            'facebook_url' => $this->facebookUrl,
            'youtube_url' => $this->youtubeUrl,
            'tiktok_url' => $this->tiktokUrl,
            'zalo_url' => $this->zaloUrl,
            'map_embedded' => $this->mapEmbedded,
            'map_longitude' => $this->mapLongitude,
            'map_latitude' => $this->mapLatitude,
            'future_direction_title' => $this->futureDirectionTitle,
            'orientation_content' => $this->orientationContent,
            'orientation_slogan' => $this->orientationSlogan,
            'bank_account_name' => $this->bankAccountName,
            'bank_account_number' => $this->bankAccountNumber,
            'bank_name' => $this->bankName,
            'tax_code' => $this->taxCode,
            'version' => $this->version,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
