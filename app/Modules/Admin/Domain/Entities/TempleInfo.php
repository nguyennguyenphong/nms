<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\Entities\Concerns\HasVersion;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

/**
 * Domain entity representing temple information and configuration.
 */
class TempleInfo extends BaseEntity
{
    use HasAuditMetadata;
    use HasVersion;

    private string $slug;

    private ?string $logo;

    private string $slogan;

    private ?string $contactPerson;

    private string $name;

    private string $address;

    private ?int $foundingYear;

    private ?string $description;

    private ?string $history;

    private ?string $openHours;

    private ?string $closeHours;

    private ?string $phone;

    private ?string $email;

    private ?string $facebookUrl;

    private ?string $youtubeUrl;

    private ?string $tiktokUrl;

    private ?string $zaloUrl;

    private ?string $mapEmbedded;

    private ?float $mapLongitude;

    private ?float $mapLatitude;

    private ?string $futureDirectionTitle;

    private ?string $orientationContent;

    private ?string $orientationSlogan;

    private ?string $bankAccountName;

    private ?string $bankAccountNumber;

    private ?string $bankName;

    private ?string $taxCode;

    private ?string $createdName;

    private ?string $updatedName;

    public function __construct(
        int $id,
        string $slug,
        string $name,
        string $address,
        ?int $foundingYear,
        ?string $description,
        ?string $history,
        ?string $openHours,
        ?string $closeHours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        string $slogan,
        ?string $contactPerson,
        ?string $facebookUrl,
        ?string $youtubeUrl,
        ?string $tiktokUrl,
        ?string $zaloUrl,
        ?string $mapEmbedded,
        ?float $mapLongitude,
        ?float $mapLatitude,
        ?string $futureDirectionTitle,
        ?string $orientationContent,
        ?string $orientationSlogan,
        ?string $bankAccountName,
        ?string $bankAccountNumber,
        ?string $bankName,
        ?string $taxCode,
        int $version,
        ?Carbon $deletedAt,
        ?Carbon $createdAt,
        ?Carbon $updatedAt,
        ?int $createdBy,
        ?int $updatedBy,
        ?string $createdName = null,
        ?string $updatedName = null,
    ) {
        $this->id = $id;
        $this->slug = $slug;
        $this->name = $name;
        $this->address = $address;
        $this->foundingYear = $foundingYear;
        $this->description = $description;
        $this->history = $history;
        $this->openHours = $openHours;
        $this->closeHours = $closeHours;
        $this->phone = $phone;
        $this->email = $email;
        $this->logo = $logo;
        $this->slogan = $slogan;
        $this->contactPerson = $contactPerson;
        $this->facebookUrl = $facebookUrl;
        $this->youtubeUrl = $youtubeUrl;
        $this->tiktokUrl = $tiktokUrl;
        $this->zaloUrl = $zaloUrl;
        $this->mapEmbedded = $mapEmbedded;
        $this->mapLongitude = $mapLongitude;
        $this->mapLatitude = $mapLatitude;
        $this->futureDirectionTitle = $futureDirectionTitle;
        $this->orientationContent = $orientationContent;
        $this->orientationSlogan = $orientationSlogan;
        $this->bankAccountName = $bankAccountName;
        $this->bankAccountNumber = $bankAccountNumber;
        $this->bankName = $bankName;
        $this->taxCode = $taxCode;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deletedAt,
            createdAt: $createdAt,
            updatedAt: $updatedAt,
            createdBy: $createdBy,
            updatedBy: $updatedBy,
        );
        $this->createdName = $createdName;
        $this->updatedName = $updatedName;
    }

    public static function create(
        ?string $slug,
        ?string $name,
        ?string $address,
        ?int $foundingYear,
        ?string $description,
        ?string $history,
        ?string $openHours,
        ?string $closeHours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        ?string $slogan,
        ?string $contactPerson,
        ?string $facebookUrl,
        ?string $youtubeUrl,
        ?string $tiktokUrl,
        ?string $zaloUrl,
        ?string $mapEmbedded,
        ?float $mapLongitude,
        ?float $mapLatitude,
        ?string $futureDirectionTitle,
        ?string $orientationContent,
        ?string $orientationSlogan,
        ?string $bankAccountName,
        ?string $bankAccountNumber,
        ?string $bankName,
        ?string $taxCode,
        ?int $createdBy,
        ?int $updatedBy
    ): self {
        return new self(
            0,
            (string) ($slug ?? ''),
            (string) ($name ?? ''),
            (string) ($address ?? ''),
            $foundingYear,
            $description,
            $history,
            $openHours,
            $closeHours,
            $phone,
            $email,
            $logo,
            (string) ($slogan ?? ''),
            $contactPerson,
            $facebookUrl,
            $youtubeUrl,
            $tiktokUrl,
            $zaloUrl,
            $mapEmbedded,
            $mapLongitude,
            $mapLatitude,
            $futureDirectionTitle,
            $orientationContent,
            $orientationSlogan,
            $bankAccountName,
            $bankAccountNumber,
            $bankName,
            $taxCode,
            1,
            null,
            null,
            null,
            $createdBy,
            $updatedBy
        );
    }

    public static function update(
        int $id,
        ?string $slug,
        ?string $name,
        ?string $address,
        ?int $foundingYear,
        ?string $description,
        ?string $history,
        ?string $openHours,
        ?string $closeHours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        ?string $slogan,
        ?string $contactPerson,
        ?string $facebookUrl,
        ?string $youtubeUrl,
        ?string $tiktokUrl,
        ?string $zaloUrl,
        ?string $mapEmbedded,
        ?float $mapLongitude,
        ?float $mapLatitude,
        ?string $futureDirectionTitle,
        ?string $orientationContent,
        ?string $orientationSlogan,
        ?string $bankAccountName,
        ?string $bankAccountNumber,
        ?string $bankName,
        ?string $taxCode,
        ?int $version,
        ?int $updatedBy
    ): self {
        return new self(
            $id,
            (string) ($slug ?? ''),
            (string) ($name ?? ''),
            (string) ($address ?? ''),
            $foundingYear,
            $description,
            $history,
            $openHours,
            $closeHours,
            $phone,
            $email,
            $logo,
            (string) ($slogan ?? ''),
            $contactPerson,
            $facebookUrl,
            $youtubeUrl,
            $tiktokUrl,
            $zaloUrl,
            $mapEmbedded,
            $mapLongitude,
            $mapLatitude,
            $futureDirectionTitle,
            $orientationContent,
            $orientationSlogan,
            $bankAccountName,
            $bankAccountNumber,
            $bankName,
            $taxCode,
            (int) ($version ?? 1),
            null,
            null,
            null,
            null,
            $updatedBy
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            slug: (string) ($attributes['slug'] ?? ''),
            name: (string) ($attributes['name'] ?? ''),
            address: (string) ($attributes['address'] ?? ''),
            foundingYear: self::parseNullableInt($attributes['founding_year'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            history: self::normalizeNullableString($attributes['history'] ?? null),
            openHours: self::normalizeNullableString($attributes['open_hours'] ?? null),
            closeHours: self::normalizeNullableString($attributes['close_hours'] ?? null),
            phone: self::normalizeNullableString($attributes['phone'] ?? null),
            email: self::normalizeNullableString($attributes['email'] ?? null),
            logo: self::normalizeNullableString($attributes['logo'] ?? null),
            slogan: (string) ($attributes['slogan'] ?? ''),
            contactPerson: self::normalizeNullableString($attributes['contact_person'] ?? null),
            facebookUrl: self::normalizeNullableString($attributes['facebook_url'] ?? null),
            youtubeUrl: self::normalizeNullableString($attributes['youtube_url'] ?? null),
            tiktokUrl: self::normalizeNullableString($attributes['tiktok_url'] ?? null),
            zaloUrl: self::normalizeNullableString($attributes['zalo_url'] ?? null),
            mapEmbedded: self::normalizeNullableString($attributes['map_embedded'] ?? null),
            mapLongitude: self::parseNullableFloat($attributes['map_longitude'] ?? null),
            mapLatitude: self::parseNullableFloat($attributes['map_latitude'] ?? null),
            futureDirectionTitle: self::normalizeNullableString($attributes['future_direction_title'] ?? null),
            orientationContent: self::normalizeNullableString($attributes['orientation_content'] ?? null),
            orientationSlogan: self::normalizeNullableString($attributes['orientation_slogan'] ?? null),
            bankAccountName: self::normalizeNullableString($attributes['bank_account_name'] ?? null),
            bankAccountNumber: self::normalizeNullableString($attributes['bank_account_number'] ?? null),
            bankName: self::normalizeNullableString($attributes['bank_name'] ?? null),
            taxCode: self::normalizeNullableString($attributes['tax_code'] ?? null),
            version: (int) ($attributes['version'] ?? 1),
            deletedAt: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            createdBy: self::parseNullableInt($attributes['created_by'] ?? null),
            updatedBy: self::parseNullableInt($attributes['updated_by'] ?? null),
            createdName: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updatedName: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
        );
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function getSlogan(): string
    {
        return $this->slogan;
    }

    public function getContactPerson(): ?string
    {
        return $this->contactPerson;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getFoundingYear(): ?int
    {
        return $this->foundingYear;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getHistory(): ?string
    {
        return $this->history;
    }

    public function getOpenHours(): ?string
    {
        return $this->openHours;
    }

    public function getCloseHours(): ?string
    {
        return $this->closeHours;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getFacebookUrl(): ?string
    {
        return $this->facebookUrl;
    }

    public function getYoutubeUrl(): ?string
    {
        return $this->youtubeUrl;
    }

    public function getTikTokUrl(): ?string
    {
        return $this->tiktokUrl;
    }

    public function getZaloUrl(): ?string
    {
        return $this->zaloUrl;
    }

    public function getMapEmbedded(): ?string
    {
        return $this->mapEmbedded;
    }

    public function getMapLongitude(): ?float
    {
        return $this->mapLongitude;
    }

    public function getMapLatitude(): ?float
    {
        return $this->mapLatitude;
    }

    public function getFutureDirectionTitle(): ?string
    {
        return $this->futureDirectionTitle;
    }

    public function getOrientationContent(): ?string
    {
        return $this->orientationContent;
    }

    public function getOrientationSlogan(): ?string
    {
        return $this->orientationSlogan;
    }

    public function getBankAccountName(): ?string
    {
        return $this->bankAccountName;
    }

    public function getBankAccountNumber(): ?string
    {
        return $this->bankAccountNumber;
    }

    public function getBankName(): ?string
    {
        return $this->bankName;
    }

    public function getTaxCode(): ?string
    {
        return $this->taxCode;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->audit->getDeletedAt();
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->audit->getUpdatedAt();
    }

    public function getCreatedBy(): ?int
    {
        return $this->audit->getCreatedBy();
    }

    public function getUpdatedBy(): ?int
    {
        return $this->audit->getUpdatedBy();
    }

    public function getCreatedName(): ?string
    {
        return $this->createdName;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updatedName;
    }
}
