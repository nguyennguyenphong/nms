<?php

namespace App\Models;

use Database\Factories\RoleUserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class RoleUser
 *
 * @property int $id
 * @property int $user_id
 * @property int $role_id
 * @property Carbon $assigned_at
 * @property int $assigned_by
 * @property Carbon|null $revoked_at
 * @property int|null $revoked_by
 * @property int $status 1: active, 0: revoked
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read User $user
 * @property-read Role $role
 * @property-read User $assigner
 * @property-read User|null $revoker
 * @property-read User $creator
 * @property-read User $updater
 */
class RoleUser extends Pivot
{
    /** @use HasFactory<RoleUserFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Indicates if the IDs are auto-incrementing.
     * Overriding base Pivot behavior because this table has a primary 'id' column.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'role_id',
        'assigned_at',
        'assigned_by',
        'revoked_at',
        'revoked_by',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'deleted_at',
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
            'role_id' => 'integer',
            'assigned_by' => 'integer',
            'revoked_by' => 'integer',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'assigned_at' => 'datetime',
            'revoked_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the user who is assigned to this role.
     *
     * @return BelongsTo<User, RoleUser>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the role associated with the user.
     *
     * @return BelongsTo<Role, RoleUser>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    /**
     * Get the staff member who assigned this role.
     *
     * @return BelongsTo<User, RoleUser>
     */
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by', 'id');
    }

    /**
     * Get the staff member who revoked this role.
     *
     * @return BelongsTo<User, RoleUser>
     */
    public function revoker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by', 'id');
    }

    /**
     * Get the system user who created this log row.
     *
     * @return BelongsTo<User, RoleUser>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the system user who last updated this log row.
     *
     * @return BelongsTo<User, RoleUser>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (RBAC Control)
     |=======================================================*/

    /**
     * Scope a query to only include active role assignments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNull('revoked_at');
    }

    /**
     * Scope a query to only include historic/revoked assignments.
     */
    public function scopeRevoked(Builder $query): Builder
    {
        return $query->where(static function (Builder $sub): void {
            $sub->where('is_active', false)
                ->orWhereNotNull('revoked_at');
        });
    }

    protected static function booted(): void
    {
        static::saving(static function (self $model): void {
            $actorId = auth('admin')->id() ?? auth()->id();

            if (! $model->is_active) {
                $model->revoked_at ??= now();
                if ($actorId !== null) {
                    $model->revoked_by ??= (int) $actorId;
                }
            } else {
                if (! $model->exists || $model->isDirty('is_active')) {
                    $model->revoked_at = null;
                    $model->revoked_by = null;
                }
                $model->assigned_at ??= now();
                if ($actorId !== null) {
                    $model->assigned_by ??= (int) $actorId;
                }
            }
        });
    }
}
