<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleInfo;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/** Data transfer object for TempleInfo operations. */
class TempleInfoDTO extends BaseDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly string $address,
        public readonly int $foundingYear,
        public readonly ?string $description,
        public readonly string $history,
        public readonly string $openHours,
        public readonly string $closeHours,
        public readonly string $phone,
        public readonly string $email,
        public readonly ?string $logo,
        public readonly string $slogan,
        public readonly ?string $facebookUrl,
        public readonly ?string $youtubeUrl,
        public readonly ?string $tiktokUrl,
        public readonly ?string $zaloUrl,
        public readonly ?string $contactPerson,
        public readonly ?string $bankAccountName,
        public readonly ?string $bankAccountNumber,
        public readonly ?string $bankName,
        public readonly ?string $taxCode,
        public readonly string $mapEmbedded,
        public readonly ?float $mapLatitude,
        public readonly ?float $mapLongitude,
        public readonly string $futureDirectionTitle,
        public readonly string $orientationContent,
        public readonly string $orientationSlogan,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        public readonly bool $removeLogo = false,
        private readonly string $operation = 'create',
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            foundingYear: self::intOrDefault($data['founding_year'] ?? null, 0),
            description: self::nullableString($data['description'] ?? null),
            history: self::nullableString($data['history'] ?? null),
            openHours: self::nullableString($data['open_hours'] ?? null),
            closeHours: self::nullableString($data['close_hours'] ?? null),
            phone: self::nullableString($data['phone'] ?? null),
            email: self::nullableString($data['email'] ?? null),
            logo: self::nonEmptyString($data['logo'] ?? null),
            slogan: (string) ($data['slogan'] ?? ''),
            facebookUrl: self::nullableString($data['facebook_url'] ?? null),
            youtubeUrl: self::nullableString($data['youtube_url'] ?? null),
            tiktokUrl: self::nullableString($data['tiktok_url'] ?? null),
            zaloUrl: self::nullableString($data['zalo_url'] ?? null),
            contactPerson: self::nullableString($data['contact_person'] ?? null),
            bankAccountName: self::nullableString($data['bank_account_name'] ?? null),
            bankAccountNumber: self::nullableString($data['bank_account_number'] ?? null),
            bankName: self::nullableString($data['bank_name'] ?? null),
            taxCode: self::nullableString($data['tax_code'] ?? null),
            mapEmbedded: self::nullableString($data['map_embedded'] ?? null),
            mapLatitude: self::parseNullableFloat($data['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($data['map_longitude'] ?? null),
            futureDirectionTitle: (string) ($data['future_direction_title'] ?? ''),
            orientationContent: (string) ($data['orientation_content'] ?? ''),
            orientationSlogan: (string) ($data['orientation_slogan'] ?? ''),
            createdBy: $userId,
            updatedBy: $userId,
            operation: 'create',
        );
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(int $id, array $data, ?int $userId): self
    {
        return new self(
            id: $id,
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            foundingYear: self::intOrDefault($data['founding_year'] ?? null, 0),
            description: self::nullableString($data['description'] ?? null),
            history: self::nullableString($data['history'] ?? null),
            openHours: self::nullableString($data['open_hours'] ?? null),
            closeHours: self::nullableString($data['close_hours'] ?? null),
            phone: self::nullableString($data['phone'] ?? null),
            email: self::nullableString($data['email'] ?? null),
            logo: self::nonEmptyString($data['logo'] ?? null),
            slogan: (string) ($data['slogan'] ?? ''),
            facebookUrl: self::nullableString($data['facebook_url'] ?? null),
            youtubeUrl: self::nullableString($data['youtube_url'] ?? null),
            tiktokUrl: self::nullableString($data['tiktok_url'] ?? null),
            zaloUrl: self::nullableString($data['zalo_url'] ?? null),
            contactPerson: self::nullableString($data['contact_person'] ?? null),
            bankAccountName: self::nullableString($data['bank_account_name'] ?? null),
            bankAccountNumber: self::nullableString($data['bank_account_number'] ?? null),
            bankName: self::nullableString($data['bank_name'] ?? null),
            taxCode: self::nullableString($data['tax_code'] ?? null),
            mapEmbedded: self::nullableString($data['map_embedded'] ?? null),
            mapLatitude: self::parseNullableFloat($data['map_latitude'] ?? null),
            mapLongitude: self::parseNullableFloat($data['map_longitude'] ?? null),
            futureDirectionTitle: (string) ($data['future_direction_title'] ?? ''),
            orientationContent: (string) ($data['orientation_content'] ?? ''),
            orientationSlogan: (string) ($data['orientation_slogan'] ?? ''),
            version: self::intOrDefault($data['version'] ?? null, 1),
            removeLogo: (bool) ($data['remove_logo'] ?? $data['logo_removed'] ?? false),
            updatedBy: $userId,
            operation: 'update',
        );
    }

    private static function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return is_scalar($value) ? (string) $value : null;
    }

    private static function nonEmptyString(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    private static function intOrDefault(mixed $value, int $default): int
    {
        return $value !== null ? (int) $value : $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function toCreateArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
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
            'facebook_url' => $this->facebookUrl,
            'youtube_url' => $this->youtubeUrl,
            'tiktok_url' => $this->tiktokUrl,
            'zalo_url' => $this->zaloUrl,
            'contact_person' => $this->contactPerson,
            'bank_account_name' => $this->bankAccountName,
            'bank_account_number' => $this->bankAccountNumber,
            'bank_name' => $this->bankName,
            'tax_code' => $this->taxCode,
            'map_embedded' => $this->mapEmbedded,
            'map_latitude' => $this->mapLatitude,
            'map_longitude' => $this->mapLongitude,
            'future_direction_title' => $this->futureDirectionTitle,
            'orientation_content' => $this->orientationContent,
            'orientation_slogan' => $this->orientationSlogan,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function toUpdateArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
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
            'facebook_url' => $this->facebookUrl,
            'youtube_url' => $this->youtubeUrl,
            'tiktok_url' => $this->tiktokUrl,
            'zalo_url' => $this->zaloUrl,
            'contact_person' => $this->contactPerson,
            'bank_account_name' => $this->bankAccountName,
            'bank_account_number' => $this->bankAccountNumber,
            'bank_name' => $this->bankName,
            'tax_code' => $this->taxCode,
            'map_embedded' => $this->mapEmbedded,
            'map_latitude' => $this->mapLatitude,
            'map_longitude' => $this->mapLongitude,
            'future_direction_title' => $this->futureDirectionTitle,
            'orientation_content' => $this->orientationContent,
            'orientation_slogan' => $this->orientationSlogan,
            'version' => $this->version,
            'updated_by' => $this->updatedBy,
        ];
    }
}
