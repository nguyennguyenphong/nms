<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleAbbot
 *
 * @property int $id
 * @property string $code Unique code for the abbot
 * @property string $dharma_name
 * @property string $full_name
 * @property int $date_of_birth
 * @property int|null $date_of_death
 * @property string $tenure
 * @property string|null $education
 * @property string|null $achievements
 * @property string|null $note
 * @property string|null $avatar
 * @property int $display_order
 * @property int $is_published 0: Hide, 1: Published
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleAbbot extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_abbots';

    protected $fillable = [
        'code',
        'dharma_name',
        'han_nom_name',
        'full_name',
        'date_of_birth',
        'date_of_death',
        'ordination_year',
        'tenure',
        'tenure_start_year',
        'tenure_end_year',
        'is_current',
        'education',
        'lineage_sect',
        'teacher_name',
        'monastic_id',
        'home_town',
        'achievements',
        'note',
        'avatar',
        'display_order',
        'is_published',
        'status',
        'version',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_published' => 'integer',
            'status' => 'integer',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'date_of_birth' => 'integer',
            'date_of_death' => 'integer',
            'ordination_year' => 'integer',
            'tenure_start_year' => 'integer',
            'tenure_end_year' => 'integer',
            'is_current' => 'integer',
            'monastic_id' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function monastic(): BelongsTo
    {
        return $this->belongsTo(Monastic::class, 'monastic_id', 'id');
    }

    public function isDeceased(): bool
    {
        return ! is_null($this->date_of_death);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->dharma_name)) {
                $model->slug = generate_unique_slug($model, $model->dharma_name);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('dharma_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->dharma_name);
            }
        });
    }
}
