<?php

namespace App\Models;

use Database\Factories\SecurityLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class SecurityLog
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $target_account The username/email attempted during login
 * @property string $event_type login, login_failed, password_change, permission_change, 2fa_failed
 * @property string $description
 * @property string $ip_address
 * @property string|null $location
 * @property string $user_agent
 * @property int $device 1: laptop, 2: ipad, 3: mobile, 4: desktop
 * @property int $status 1: success, 2: failed, 3: suspicious
 * @property int $severity 1: low, 2: medium, 3: high, 4: critical
 * @property Carbon $created_at
 * @property-read User|null $user
 */
class SecurityLog extends Model
{
    /** @use HasFactory<SecurityLogFactory> */
    use HasFactory;

    /**
     * Disable updated_at column since security logs are strictly write-only.
     * Table migration only defines created_at.
     */
    const UPDATED_AT = null;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'security_logs';

    /**
     * The attributes that are mass assignable.
     * Mass assignment is safe only during initial creation.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'username_snapshot',
        'role_code_snapshot',
        'impersonated_by',
        'target_account',
        'module',
        'subsystem',
        'event_type',
        'action',
        'table_name',
        'record_id',
        'target_summary',
        'description',
        'old_data',
        'new_data',
        'diff_data',
        'changed_fields',
        'location',
        'ip_address',
        'ip_country',
        'user_agent',
        'client_type',
        'session_id',
        'device_id',
        'device',
        'request_id',
        'trace_id',
        'span_id',
        'method',
        'url',
        'query_params',
        'status_code',
        'duration_ms',
        'status',
        'severity',
        'is_security_event',
        'error_message',
        'stack_trace',
        'reason',
        'approved_by',
        'metadata',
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
            'impersonated_by' => 'integer',
            'approved_by' => 'integer',
            'record_id' => 'integer',
            'old_data' => 'array',
            'new_data' => 'array',
            'diff_data' => 'array',
            'changed_fields' => 'array',
            'query_params' => 'array',
            'metadata' => 'array',
            'status_code' => 'integer',
            'duration_ms' => 'integer',
            'is_security_event' => 'boolean',
            'device' => 'integer',
            'status' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /* =======================================================
     | CONSTANTS FOR DOMAIN LOGIC (Clean Code Standards)
     |=======================================================*/

    // Device Types
    const DEVICE_LAPTOP = 1;

    const DEVICE_IPAD = 2;

    const DEVICE_MOBILE = 3;

    const DEVICE_DESKTOP = 4;

    // Statuses
    const STATUS_SUCCESS = 1;

    const STATUS_FAILED = 2;

    const STATUS_SUSPICIOUS = 3;

    // Severity Levels
    const SEVERITY_LOW = 1;

    const SEVERITY_MEDIUM = 2;

    const SEVERITY_HIGH = 3;

    const SEVERITY_CRITICAL = 4;

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the user linked to this security event.
     * Nullable because pre-authentication failures (like wrong usernames) won't have an ID.
     *
     * @return BelongsTo<User, SecurityLog>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /* =======================================================
     | SCOPES (Threat Hunting & Alerting)
     |=======================================================*/

    /**
     * Scope a query to only include critical or high severity logs for instant alerts.
     */
    public function scopeHighRisk(Builder $query): Builder
    {
        return $query->whereIn('severity', ['CRITICAL', 'SECURITY_ALERT', 'ERROR', (string) self::SEVERITY_HIGH, (string) self::SEVERITY_CRITICAL]);
    }

    /**
     * Scope a query to filter logs marked as suspicious.
     */
    public function scopeSuspicious(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SUSPICIOUS);
    }

    /**
     * Scope a query to filter logs by a specific IP Address.
     */
    public function scopeFromIp(Builder $query, string $ipAddress): Builder
    {
        return $query->where('ip_address', $ipAddress);
    }

    /* =======================================================
     | MODEL EVENTS & TAMPER-PROOF PROTECTION
     |=======================================================*/

    /**
     * The "booted" method of the model.
     * Severe constraint ensuring logs can neither be updated nor deleted.
     */
    protected static function booted(): void
    {
        static::updating(function (SecurityLog $log) {
            return false; // Blocks any update attempt
        });

        static::deleting(function (SecurityLog $log) {
            return false; // Blocks any delete/destroy attempt
        });
    }
}
