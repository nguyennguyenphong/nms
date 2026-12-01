<?php

namespace App\Modules\Admin\Application\DTOs\TempleInfo;

/** Data transfer object for TempleInfo operations. */
class TempleInfoDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly string $address,
        public readonly int $founding_year,
        public readonly ?string $description,
        public readonly string $history,
        public readonly string $open_hours,
        public readonly string $close_hours,
        public readonly string $phone,
        public readonly string $email,
        public readonly string $logo,
        public readonly string $slogan,
        public readonly ?string $facebook_url,
        public readonly ?string $youtube_url,
        public readonly ?string $tiktok_url,
        public readonly ?string $zalo_url,
        public readonly ?string $contact_person,
        public readonly ?string $bank_account_name,
        public readonly ?string $bank_account_number,
        public readonly ?string $bank_name,
        public readonly ?string $tax_code,
        public readonly string $map_embedded,
        public readonly ?float $map_latitude,
        public readonly ?float $map_longitude,
        public readonly string $future_direction_title,
        public readonly string $orientation_content,
        public readonly string $orientation_slogan,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?string $code = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            founding_year: isset($data['founding_year']) ? (int) $data['founding_year'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            history: isset($data['history']) ? (string) $data['history'] : null,
            open_hours: isset($data['open_hours']) ? (string) $data['open_hours'] : null,
            close_hours: isset($data['close_hours']) ? (string) $data['close_hours'] : null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            logo: (string) ($data['logo'] ?? ''),
            slogan: (string) ($data['slogan'] ?? ''),
            facebook_url: $data['facebook_url'] ?? null,
            youtube_url: $data['youtube_url'] ?? null,
            tiktok_url: $data['tiktok_url'] ?? null,
            zalo_url: $data['zalo_url'] ?? null,
            contact_person: $data['contact_person'] ?? null,
            bank_account_name: $data['bank_account_name'] ?? null,
            bank_account_number: $data['bank_account_number'] ?? null,
            bank_name: $data['bank_name'] ?? null,
            tax_code: $data['tax_code'] ?? null,
            map_embedded: $data['map_embedded'] ?? null,
            map_latitude: isset($data['map_latitude']) ? (float) $data['map_latitude'] : null,
            map_longitude: isset($data['map_longitude']) ? (float) $data['map_longitude'] : null,
            future_direction_title: (string) ($data['future_direction_title'] ?? ''),
            orientation_content: (string) ($data['orientation_content'] ?? ''),
            orientation_slogan: (string) ($data['orientation_slogan'] ?? ''),
            created_by: $userId,
            updated_by: $userId, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(string $code, array $data, ?int $userId): self
    {
        return new self(
            code: $code,
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            founding_year: isset($data['founding_year']) ? (int) $data['founding_year'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            history: isset($data['history']) ? (string) $data['history'] : null,
            open_hours: isset($data['open_hours']) ? (string) $data['open_hours'] : null,
            close_hours: isset($data['close_hours']) ? (string) $data['close_hours'] : null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            logo: (string) ($data['logo'] ?? ''),
            slogan: (string) ($data['slogan'] ?? ''),
            facebook_url: $data['facebook_url'] ?? null,
            youtube_url: $data['youtube_url'] ?? null,
            tiktok_url: $data['tiktok_url'] ?? null,
            zalo_url: $data['zalo_url'] ?? null,
            contact_person: $data['contact_person'] ?? null,
            bank_account_name: $data['bank_account_name'] ?? null,
            bank_account_number: $data['bank_account_number'] ?? null,
            bank_name: $data['bank_name'] ?? null,
            tax_code: $data['tax_code'] ?? null,
            map_embedded: $data['map_embedded'] ?? null,
            map_latitude: isset($data['map_latitude']) ? (float) $data['map_latitude'] : null,
            map_longitude: isset($data['map_longitude']) ? (float) $data['map_longitude'] : null,
            future_direction_title: (string) ($data['future_direction_title'] ?? ''),
            orientation_content: (string) ($data['orientation_content'] ?? ''),
            orientation_slogan: (string) ($data['orientation_slogan'] ?? ''),
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId, operation: 'update');
    }

    public function toArray(): array
    {
        return match ($this->operation) {
            'create' => $this->toCreateArray(),
            'update' => $this->toUpdateArray(),
            default => $this->toCreateArray(),
        };
    }

    private function toCreateArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'address' => $this->address,
            'founding_year' => $this->founding_year,
            'description' => $this->description,
            'history' => $this->history,
            'open_hours' => $this->open_hours,
            'close_hours' => $this->close_hours,
            'phone' => $this->phone,
            'email' => $this->email,
            'logo' => $this->logo,
            'slogan' => $this->slogan,
            'facebook_url' => $this->facebook_url,
            'youtube_url' => $this->youtube_url,
            'tiktok_url' => $this->tiktok_url,
            'zalo_url' => $this->zalo_url,
            'contact_person' => $this->contact_person,
            'bank_account_name' => $this->bank_account_name,
            'bank_account_number' => $this->bank_account_number,
            'bank_name' => $this->bank_name,
            'tax_code' => $this->tax_code,
            'map_embedded' => $this->map_embedded,
            'map_latitude' => $this->map_latitude,
            'map_longitude' => $this->map_longitude,
            'future_direction_title' => $this->future_direction_title,
            'orientation_content' => $this->orientation_content,
            'orientation_slogan' => $this->orientation_slogan,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    private function toUpdateArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'address' => $this->address,
            'founding_year' => $this->founding_year,
            'description' => $this->description,
            'history' => $this->history,
            'open_hours' => $this->open_hours,
            'close_hours' => $this->close_hours,
            'phone' => $this->phone,
            'email' => $this->email,
            'logo' => $this->logo,
            'slogan' => $this->slogan,
            'facebook_url' => $this->facebook_url,
            'youtube_url' => $this->youtube_url,
            'tiktok_url' => $this->tiktok_url,
            'zalo_url' => $this->zalo_url,
            'contact_person' => $this->contact_person,
            'bank_account_name' => $this->bank_account_name,
            'bank_account_number' => $this->bank_account_number,
            'bank_name' => $this->bank_name,
            'tax_code' => $this->tax_code,
            'map_embedded' => $this->map_embedded,
            'map_latitude' => $this->map_latitude,
            'map_longitude' => $this->map_longitude,
            'future_direction_title' => $this->future_direction_title,
            'orientation_content' => $this->orientation_content,
            'orientation_slogan' => $this->orientation_slogan,
            'version' => $this->version,
            'updated_by' => $this->updated_by,
        ];
    }
}
