<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Class UserSession
 *
 * Eloquent model representing the user_sessions table (database session driver).
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $payload
 * @property int $last_activity
 * @property string $device
 * @property Carbon|null $expires_at
 * @property Carbon|null $revoked_at
 * @property Carbon $created_at
 * @property-read User|null $user
 *
 * @method static Builder|UserSession active()
 * @method static Builder|UserSession forUser(int $userId)
 */
class UserSession extends Model
{
    use HasFactory;

    /**
     * The primary key is the session ID string.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Disable updated_at column since table only defines created_at.
     */
    const UPDATED_AT = null;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_sessions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'session_token',
        'user_id',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity',
        'last_activity_at',
        'device',
        'is_suspicious',
        'suspicious_reason',
        'expires_at',
        'revoked_at',
        'created_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'last_activity' => 'integer',
            'is_suspicious' => 'boolean',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Alias getter for session_token mapped to id for backward compatibility.
     */
    public function getSessionTokenAttribute(): ?string
    {
        return $this->attributes['id'] ?? null;
    }

    /**
     * Alias setter for session_token mapped to id for backward compatibility.
     */
    public function setSessionTokenAttribute(?string $value): void
    {
        if ($value !== null) {
            $this->attributes['id'] = $value;
        }
    }

    /**
     * Alias getter for last_activity_at mapped to last_activity.
     */
    public function getLastActivityAtAttribute(): ?Carbon
    {
        return ! empty($this->attributes['last_activity'])
            ? Carbon::createFromTimestamp($this->attributes['last_activity'])
            : null;
    }

    /**
     * Alias setter for last_activity_at mapped to last_activity.
     */
    public function setLastActivityAtAttribute(mixed $value): void
    {
        if ($value instanceof Carbon) {
            $this->attributes['last_activity'] = $value->timestamp;
        } elseif (is_numeric($value)) {
            $this->attributes['last_activity'] = (int) $value;
        } elseif (is_string($value)) {
            $this->attributes['last_activity'] = Carbon::parse($value)->timestamp;
        }
    }

    /**
     * Boot the model lifecycle hooks.
     */
    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            if (empty($model->id) && ! empty($model->attributes['session_token'])) {
                $model->id = $model->attributes['session_token'];
            }
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
            if (! isset($model->attributes['payload'])) {
                $model->attributes['payload'] = '';
            }
            if (empty($model->attributes['last_activity'])) {
                $model->attributes['last_activity'] = time();
            }
            if (empty($model->attributes['device'])) {
                $model->attributes['device'] = 'other';
            }
        });
    }

    /**
     * Get the user that owns the session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include active sessions (unrevoked and unexpired).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('revoked_at')
            ->where(function (Builder $subQuery) {
                $subQuery->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope a query for a specific user ID.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Determine if the session has been revoked.
     */
    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    /**
     * Determine if the session has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /**
     * Revoke the session.
     */
    public function revoke(): bool
    {
        $this->revoked_at = now();

        return $this->save();
    }
}
