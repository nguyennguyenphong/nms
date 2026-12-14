<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\UserSession;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;
use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Data transfer object for creating a UserSession.
 */
class CreateUserSessionDTO extends BaseDTO
{
    public function __construct(
        public readonly string $id,
        public readonly ?int $userId,
        public readonly ?string $ipAddress,
        public readonly ?string $userAgent,
        public readonly string $payload,
        public readonly int $lastActivity,
        public readonly string $device,
        public readonly ?Carbon $expiresAt,
        public readonly ?Carbon $revokedAt
    ) {}

    /**
     * Create a user session DTO from request or session data.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $id = $data['id'] ?? $data['session_token'] ?? null;
        $lastActivity = $data['last_activity'] ?? null;
        if ($lastActivity === null && ! empty($data['last_activity_at'])) {
            $lastActivity = Carbon::parse($data['last_activity_at'])->timestamp;
        }

        return new self(
            id: is_string($id) && $id !== '' ? $id : (string) Str::uuid(),
            userId: self::parseNullableInt($data['user_id'] ?? null),
            ipAddress: $data['ip_address'] ?? null,
            userAgent: $data['user_agent'] ?? null,
            payload: (string) ($data['payload'] ?? ''),
            lastActivity: is_numeric($lastActivity) ? (int) $lastActivity : time(),
            device: (string) ($data['device'] ?? 'other'),
            expiresAt: ! empty($data['expires_at']) ? Carbon::parse($data['expires_at']) : null,
            revokedAt: ! empty($data['revoked_at']) ? Carbon::parse($data['revoked_at']) : null
        );
    }
}
