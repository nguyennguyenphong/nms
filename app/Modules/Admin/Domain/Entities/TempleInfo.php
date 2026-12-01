<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleInfo
{
    private ?int $id;

    private ?string $code;

    private ?string $slug;

    private ?string $logo;

    private ?string $slogan;

    private ?string $contact_person;

    private ?string $name;

    private ?string $address;

    private ?int $founding_year;

    private ?string $description;

    private ?string $history;

    private ?string $open_hours;

    private ?string $close_hours;

    private ?string $phone;

    private ?string $email;

    private ?string $facebook_url;

    private ?string $youtube_url;

    private ?string $tiktok_url;

    private ?string $zalo_url;

    private ?string $map_embedded;

    private ?float $map_longitude;

    private ?float $map_latitude;

    private ?string $future_direction_title;

    private ?string $orientation_content;

    private ?string $orientation_slogan;

    private ?string $bank_account_name;

    private ?string $bank_account_number;

    private ?string $bank_name;

    private ?string $tax_code;

    private ?int $version;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->slug = $slug;
        $this->name = $name;
        $this->address = $address;
        $this->founding_year = $founding_year;
        $this->description = $description;
        $this->history = $history;
        $this->open_hours = $open_hours;
        $this->close_hours = $close_hours;
        $this->phone = $phone;
        $this->email = $email;
        $this->logo = $logo;
        $this->slogan = $slogan;
        $this->contact_person = $contact_person;
        $this->facebook_url = $facebook_url;
        $this->youtube_url = $youtube_url;
        $this->tiktok_url = $tiktok_url;
        $this->zalo_url = $zalo_url;
        $this->map_embedded = $map_embedded;
        $this->map_longitude = $map_longitude;
        $this->map_latitude = $map_latitude;
        $this->future_direction_title = $future_direction_title;
        $this->orientation_content = $orientation_content;
        $this->orientation_slogan = $orientation_slogan;
        $this->bank_account_name = $bank_account_name;
        $this->bank_account_number = $bank_account_number;
        $this->bank_name = $bank_name;
        $this->tax_code = $tax_code;
        $this->version = $version;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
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
            null,
            $slug,
            $name,
            $address,
            $founding_year,
            $description,
            $history,
            $open_hours,
            $close_hours,
            $phone,
            $email,
            $logo,
            $slogan,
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
        ?int $id,
        ?string $code,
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
            $code,
            $slug,
            $name,
            $address,
            $founding_year,
            $description,
            $history,
            $open_hours,
            $close_hours,
            $phone,
            $email,
            $logo,
            $slogan,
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
            $version,
            null,
            null,
            null,
            null,
            $updated_by
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVersion(): ?int
    {
        return $this->version;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function getSlogan(): ?string
    {
        return $this->slogan;
    }

    public function getContactPerson(): ?string
    {
        return $this->contact_person;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getFoundingYear(): ?int
    {
        return $this->founding_year;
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
        return $this->open_hours;
    }

    public function getCloseHours(): ?string
    {
        return $this->close_hours;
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
        return $this->facebook_url;
    }

    public function getYoutubeUrl(): ?string
    {
        return $this->youtube_url;
    }

    public function getTikTokUrl(): ?string
    {
        return $this->tiktok_url;
    }

    public function getZaloUrl(): ?string
    {
        return $this->zalo_url;
    }

    public function getMapEmbedded(): ?string
    {
        return $this->map_embedded;
    }

    public function getMapLongitude(): ?float
    {
        return $this->map_longitude;
    }

    public function getMapLatitude(): ?float
    {
        return $this->map_latitude;
    }

    public function getFutureDirectionTitle(): ?string
    {
        return $this->future_direction_title;
    }

    public function getOrientationContent(): ?string
    {
        return $this->orientation_content;
    }

    public function getOrientationSlogan(): ?string
    {
        return $this->orientation_slogan;
    }

    public function getBankAccountName(): ?string
    {
        return $this->bank_account_name;
    }

    public function getBankAccountNumber(): ?string
    {
        return $this->bank_account_number;
    }

    public function getBankName(): ?string
    {
        return $this->bank_name;
    }

    public function getTaxCode(): ?string
    {
        return $this->tax_code;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
