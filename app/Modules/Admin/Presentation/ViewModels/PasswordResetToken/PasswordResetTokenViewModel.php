<?php

namespace App\Modules\Admin\Presentation\ViewModels\PasswordResetToken;

class PasswordResetTokenViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $email,
        public readonly ?string $token,
        public readonly ?string $expires_at,
        public readonly ?string $used_at,
        public readonly ?string $created_at
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            email: $entity->getEmail(),
            token: $entity->getToken(),
            expires_at: $entity->getExpiresAt()?->toDateTimeString(),
            used_at: $entity->getUsedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString()
        );
    }
}
