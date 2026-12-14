<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\PasswordResetToken;

use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class PasswordResetTokenViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly string $token,
        public readonly ?string $expiresAt,
        public readonly ?string $usedAt,
        public readonly string $createdAt,
    ) {}

    public static function fromEntity(PasswordResetTokenEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            email: $entity->getEmail(),
            token: $entity->getToken(),
            expiresAt: $entity->getExpiresAt()?->toDateTimeString(),
            usedAt: $entity->getUsedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'token' => $this->token,
            'expires_at' => self::formatNullableDatetime($this->expiresAt),
            'used_at' => self::formatNullableDatetime($this->usedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
        ];
    }
}
