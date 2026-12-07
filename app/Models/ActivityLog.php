<?php

namespace App\Models;

use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * Class ActivityLog
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $action create, update, delete, login...
 * @property string|null $loggable_type
 * @property int|null $loggable_id
 * @property string $description
 * @property array|null $old_values
 * @property array|null $new_values
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property int $status 1: success, 2: failed
 * @property string|null $error_message
 * @property Carbon $created_at
 * @property-read User|null $user
 * @property-read Model|null $loggable
 */
class ActivityLog extends Model
{
    /** @use HasFactory<ActivityLogFactory> */
    use HasFactory;

    /**
     * Disable updated_at column since activity logs are immutable.
     * Table migration only defines created_at.
     */
    const UPDATED_AT = null;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'activity_logs';

    /**
     * The attributes that are mass assignable.
     * Only allow mass assignment upon creation.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'username_snapshot',
        'role_code_snapshot',
        'impersonated_by',
        'module',
        'subsystem',
        'action',
        'severity',
        'model_type',
        'model_name',
        'table_name',
        'record_id',
        'target_summary',
        'loggable_type',
        'loggable_id',
        'description',
        'old_values',
        'new_values',
        'diff_data',
        'changed_fields',
        'ip_address',
        'ip_country',
        'user_agent',
        'client_type',
        'session_id',
        'device_id',
        'request_id',
        'trace_id',
        'span_id',
        'method',
        'url',
        'query_params',
        'status_code',
        'duration_ms',
        'status',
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
            'loggable_id' => 'integer',
            'old_values' => 'array',
            'new_values' => 'array',
            'diff_data' => 'array',
            'changed_fields' => 'array',
            'query_params' => 'array',
            'metadata' => 'array',
            'status_code' => 'integer',
            'duration_ms' => 'integer',
            'is_security_event' => 'boolean',
            'status' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the user who performed the action.
     * Nullable because some actions are system-generated or pre-auth (e.g., failed logins).
     *
     * @return BelongsTo<User, ActivityLog>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, ActivityLog>
     */
    public function impersonator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'impersonated_by');
    }

    /**
     * @return BelongsTo<User, ActivityLog>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the owning loggable model (Polymorphic Relation).
     *
     * @return MorphTo<Model, ActivityLog>
     */
    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }

    /* =======================================================
     | SCOPES (Analytics & Security Monitoring)
     |=======================================================*/

    /**
     * Scope a query to only include successful logs.
     */
    public function scopeSuccess(Builder $query): Builder
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to only include failed logs (useful for security alerts).
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', 2);
    }

    /**
     * Scope a query to filter logs by a specific action type.
     */
    public function scopeOfAction(Builder $query, string $action): Builder
    {
        return $query->where('action', $action);
    }

    /* =======================================================
     | MODEL EVENTS & IMMUTABILITY PROTECTION
     |=======================================================*/

    /**
     * The "booted" method of the model.
     * Strict guard to prevent modification or deletion of audit logs.
     */
    protected static function booted(): void
    {
        static::updating(function (ActivityLog $log) {
            return false; // Prevent update
        });

        static::deleting(function (ActivityLog $log) {
            return false; // Prevent delete
        });
    }
}
