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
        ?int $founding_year,
        ?string $description,
        ?string $history,
        ?string $open_hours,
        ?string $close_hours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        string $slogan,
        ?string $contact_person,
        ?string $facebook_url,
        ?string $youtube_url,
        ?string $tiktok_url,
        ?string $zalo_url,
        ?string $map_embedded,
        ?float $map_longitude,
        ?float $map_latitude,
        ?string $future_direction_title,
        ?string $orientation_content,
        ?string $orientation_slogan,
        ?string $bank_account_name,
        ?string $bank_account_number,
        ?string $bank_name,
        ?string $tax_code,
        int $version,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $updated_name = null,
    ) {
        $this->id = $id;
        $this->slug = $slug;
        $this->name = $name;
        $this->address = $address;
        $this->foundingYear = $founding_year;
        $this->description = $description;
        $this->history = $history;
        $this->openHours = $open_hours;
        $this->closeHours = $close_hours;
        $this->phone = $phone;
        $this->email = $email;
        $this->logo = $logo;
        $this->slogan = $slogan;
        $this->contactPerson = $contact_person;
        $this->facebookUrl = $facebook_url;
        $this->youtubeUrl = $youtube_url;
        $this->tiktokUrl = $tiktok_url;
        $this->zaloUrl = $zalo_url;
        $this->mapEmbedded = $map_embedded;
        $this->mapLongitude = $map_longitude;
        $this->mapLatitude = $map_latitude;
        $this->futureDirectionTitle = $future_direction_title;
        $this->orientationContent = $orientation_content;
        $this->orientationSlogan = $orientation_slogan;
        $this->bankAccountName = $bank_account_name;
        $this->bankAccountNumber = $bank_account_number;
        $this->bankName = $bank_name;
        $this->taxCode = $tax_code;
        $this->version = $version;
        $this->audit = new AuditMetadata(
            deletedAt: $deleted_at,
            createdAt: $created_at,
            updatedAt: $updated_at,
            createdBy: $created_by,
            updatedBy: $updated_by,
        );
        $this->createdName = $created_name;
        $this->updatedName = $updated_name;
    }

    public static function create(
        ?string $slug,
        ?string $name,
        ?string $address,
        ?int $founding_year,
        ?string $description,
        ?string $history,
        ?string $open_hours,
        ?string $close_hours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        ?string $slogan,
        ?string $contact_person,
        ?string $facebook_url,
        ?string $youtube_url,
        ?string $tiktok_url,
        ?string $zalo_url,
        ?string $map_embedded,
        ?float $map_longitude,
        ?float $map_latitude,
        ?string $future_direction_title,
        ?string $orientation_content,
        ?string $orientation_slogan,
        ?string $bank_account_name,
        ?string $bank_account_number,
        ?string $bank_name,
        ?string $tax_code,
        ?int $created_by,
        ?int $updated_by
    ): self {
        return new self(
            0,
            (string) ($slug ?? ''),
            (string) ($name ?? ''),
            (string) ($address ?? ''),
            $founding_year,
            $description,
            $history,
            $open_hours,
            $close_hours,
            $phone,
            $email,
            $logo,
            (string) ($slogan ?? ''),
            $contact_person,
            $facebook_url,
            $youtube_url,
            $tiktok_url,
            $zalo_url,
            $map_embedded,
            $map_longitude,
            $map_latitude,
            $future_direction_title,
            $orientation_content,
            $orientation_slogan,
            $bank_account_name,
            $bank_account_number,
            $bank_name,
            $tax_code,
            1,
            null,
            null,
            null,
            $created_by,
            $updated_by
        );
    }

    public static function update(
        int $id,
        ?string $slug,
        ?string $name,
        ?string $address,
        ?int $founding_year,
        ?string $description,
        ?string $history,
        ?string $open_hours,
        ?string $close_hours,
        ?string $phone,
        ?string $email,
        ?string $logo,
        ?string $slogan,
        ?string $contact_person,
        ?string $facebook_url,
        ?string $youtube_url,
        ?string $tiktok_url,
        ?string $zalo_url,
        ?string $map_embedded,
        ?float $map_longitude,
        ?float $map_latitude,
        ?string $future_direction_title,
        ?string $orientation_content,
        ?string $orientation_slogan,
        ?string $bank_account_name,
        ?string $bank_account_number,
        ?string $bank_name,
        ?string $tax_code,
        ?int $version,
        ?int $updated_by
    ): self {
        return new self(
            $id,
            (string) ($slug ?? ''),
            (string) ($name ?? ''),
            (string) ($address ?? ''),
            $founding_year,
            $description,
            $history,
            $open_hours,
            $close_hours,
            $phone,
            $email,
            $logo,
            (string) ($slogan ?? ''),
            $contact_person,
            $facebook_url,
            $youtube_url,
            $tiktok_url,
            $zalo_url,
            $map_embedded,
            $map_longitude,
            $map_latitude,
            $future_direction_title,
            $orientation_content,
            $orientation_slogan,
            $bank_account_name,
            $bank_account_number,
            $bank_name,
            $tax_code,
            (int) ($version ?? 1),
            null,
            null,
            null,
            null,
            $updated_by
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
            founding_year: self::parseNullableInt($attributes['founding_year'] ?? null),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            history: self::normalizeNullableString($attributes['history'] ?? null),
            open_hours: self::normalizeNullableString($attributes['open_hours'] ?? null),
            close_hours: self::normalizeNullableString($attributes['close_hours'] ?? null),
            phone: self::normalizeNullableString($attributes['phone'] ?? null),
            email: self::normalizeNullableString($attributes['email'] ?? null),
            logo: self::normalizeNullableString($attributes['logo'] ?? null),
            slogan: (string) ($attributes['slogan'] ?? ''),
            contact_person: self::normalizeNullableString($attributes['contact_person'] ?? null),
            facebook_url: self::normalizeNullableString($attributes['facebook_url'] ?? null),
            youtube_url: self::normalizeNullableString($attributes['youtube_url'] ?? null),
            tiktok_url: self::normalizeNullableString($attributes['tiktok_url'] ?? null),
            zalo_url: self::normalizeNullableString($attributes['zalo_url'] ?? null),
            map_embedded: self::normalizeNullableString($attributes['map_embedded'] ?? null),
            map_longitude: self::parseNullableFloat($attributes['map_longitude'] ?? null),
            map_latitude: self::parseNullableFloat($attributes['map_latitude'] ?? null),
            future_direction_title: self::normalizeNullableString($attributes['future_direction_title'] ?? null),
            orientation_content: self::normalizeNullableString($attributes['orientation_content'] ?? null),
            orientation_slogan: self::normalizeNullableString($attributes['orientation_slogan'] ?? null),
            bank_account_name: self::normalizeNullableString($attributes['bank_account_name'] ?? null),
            bank_account_number: self::normalizeNullableString($attributes['bank_account_number'] ?? null),
            bank_name: self::normalizeNullableString($attributes['bank_name'] ?? null),
            tax_code: self::normalizeNullableString($attributes['tax_code'] ?? null),
            version: (int) ($attributes['version'] ?? 1),
            deleted_at: self::parseNullableCarbon($attributes['deleted_at'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updated_at: self::parseNullableCarbon($attributes['updated_at'] ?? null),
            created_by: self::parseNullableInt($attributes['created_by'] ?? null),
            updated_by: self::parseNullableInt($attributes['updated_by'] ?? null),
            created_name: isset($attributes['created_name']) ? (string) $attributes['created_name'] : null,
            updated_name: isset($attributes['updated_name']) ? (string) $attributes['updated_name'] : null,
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
