<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\PersonalAccessToken;

use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PersonalAccessTokenViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $tokenableType,
        public readonly int $tokenableId,
        public readonly string $name,
        public readonly string $tokenHash,
        public readonly ?array $abilities,
        public readonly ?string $lastUsedAt,
        public readonly ?string $expiresAt,
        public readonly ?string $revokedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromEntity(PersonalAccessTokenEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            tokenableType: $entity->getTokenableType(),
            tokenableId: $entity->getTokenableId(),
            name: $entity->getName(),
            tokenHash: $entity->getTokenHash(),
            abilities: $entity->getAbilities(),
            lastUsedAt: $entity->getLastUsedAt()?->toDateTimeString(),
            expiresAt: $entity->getExpiresAt()?->toDateTimeString(),
            revokedAt: $entity->getRevokedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tokenable_type' => $this->tokenableType,
            'tokenable_id' => $this->tokenableId,
            'name' => $this->name,
            'token_hash' => $this->tokenHash,
            'abilities' => $this->abilities,
            'last_used_at' => self::formatNullableDatetime($this->lastUsedAt),
            'expires_at' => self::formatNullableDatetime($this->expiresAt),
            'revoked_at' => self::formatNullableDatetime($this->revokedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
        ];
    }
}
