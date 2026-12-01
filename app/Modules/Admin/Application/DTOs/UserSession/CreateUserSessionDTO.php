<?php

namespace App\Modules\Admin\Application\DTOs\UserSession;

use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateUserSessionDTO
{
    public function __construct(
        public readonly string $id,
        public readonly ?int $user_id,
        public readonly ?string $ip_address,
        public readonly ?string $user_agent,
        public readonly string $payload,
        public readonly int $last_activity,
        public readonly string $device,
        public readonly ?Carbon $expires_at,
        public readonly ?Carbon $revoked_at
    ) {}

    public static function fromArray(array $data): self
    {
        $id = $data['id'] ?? $data['session_token'] ?? null;
        $lastActivity = $data['last_activity'] ?? null;
        if ($lastActivity === null && ! empty($data['last_activity_at'])) {
            $lastActivity = Carbon::parse($data['last_activity_at'])->timestamp;
        }

        return new self(
            id: is_string($id) && $id !== '' ? $id : (string) Str::uuid(),
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            ip_address: $data['ip_address'] ?? null,
            user_agent: $data['user_agent'] ?? null,
            payload: (string) ($data['payload'] ?? ''),
            last_activity: is_numeric($lastActivity) ? (int) $lastActivity : time(),
            device: (string) ($data['device'] ?? 'other'),
            expires_at: ! empty($data['expires_at']) ? Carbon::parse($data['expires_at']) : null,
            revoked_at: ! empty($data['revoked_at']) ? Carbon::parse($data['revoked_at']) : null
        );
    }
}
