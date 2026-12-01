<?php

namespace App\Models;

use Database\Factories\PermissionModelFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class PermissionModel
 *
 * @property int $id
 * @property int $model_id
 * @property int $permission_id
 * @property string $code
 * @property bool $is_active
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read \App\Models\Model $registeredModel
 * @property-read Permission $permission
 * @property-read User $creator
 * @property-read User $updater
 */
class PermissionModel extends Model
{
    /** @use HasFactory<PermissionModelFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'permission_models';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'model_id',
        'permission_id',
        'code',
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
            'model_id' => 'integer',
            'permission_id' => 'integer',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the core target model.
     * Named 'registeredModel' to distinguish from Laravel's base 'model' keyword.
     *
     * @return BelongsTo<Model, PermissionModel>
     */
    public function registeredModel(): BelongsTo
    {
        return $this->belongsTo(Model::class, 'model_id', 'id');
    }

    /**
     * Get the associated permission.
     *
     * @return BelongsTo<Permission, PermissionModel>
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'id');
    }

    /**
     * Get the user who mapped this permission to the model.
     *
     * @return BelongsTo<User, PermissionModel>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this permission-model mapping.
     *
     * @return BelongsTo<User, PermissionModel>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization)
     |=======================================================*/

    /**
     * Scope a query to only include active permission-model mappings.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }
        });
    }
}
