<?php

namespace App\Models;

use Database\Factories\MonasticFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class Monastic
 *
 * @property int $id
 * @property string $code
 * @property int $version
 * @property string $dharma_name
 * @property string|null $full_name
 * @property string|null $han_nom_name
 * @property string|null $lineage_sect
 * @property string|null $teacher_name
 * @property string $gender
 * @property string|null $role_at_temple
 * @property string|null $rank_title
 * @property string|null $avatar
 * @property int $display_order
 * @property int|null $user_id
 * @property bool $is_current
 * @property bool $is_published
 * @property bool $is_deceased
 * @property int|null $date_of_death
 * @property Carbon|null $ordination_date
 * @property Carbon|null $precept_date
 * @property string|null $education_level
 * @property string|null $biography
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property-read User|null $user
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class Monastic extends Model
{
    /** @use HasFactory<MonasticFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'monastics';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'version',
        'dharma_name',
        'full_name',
        'han_nom_name',
        'lineage_sect',
        'teacher_name',
        'gender',
        'role_at_temple',
        'rank_title',
        'avatar',
        'display_order',
        'user_id',
        'is_current',
        'is_published',
        'is_deceased',
        'date_of_death',
        'ordination_date',
        'precept_date',
        'education_level',
        'biography',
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
            'version' => 'integer',
            'user_id' => 'integer',
            'display_order' => 'integer',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'is_deceased' => 'boolean',
            'date_of_death' => 'integer',
            'ordination_date' => 'date',
            'precept_date' => 'date',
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
     * Get the user account associated with this monastic.
     *
     * @return BelongsTo<User, Monastic>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the user who created this monastic record.
     *
     * @return BelongsTo<User, Monastic>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this monastic record.
     *
     * @return BelongsTo<User, Monastic>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Query Filtering & Performance)
     |=======================================================*/

    /**
     * Scope a query to retrieve currently active and published monastics.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where('is_current', true);
    }

    /**
     * Scope a query to retrieve published monastics.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to retrieve currently serving monastics.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    /**
     * Scope a query to retrieve monastics who are alive.
     */
    public function scopeAlive(Builder $query): Builder
    {
        return $query->where('is_deceased', false);
    }

    /**
     * Scope a query to retrieve deceased monastics.
     */
    public function scopeDeceased(Builder $query): Builder
    {
        return $query->where('is_deceased', true);
    }

    /**
     * Scope a query to order monastics by display priority.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')
            ->orderBy('id');
    }

    /* =======================================================
     | UTILITIES / DOMAIN LOGIC
     |=======================================================*/

    /**
     * Model boot lifecycle hooks for automated attributes.
     */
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
