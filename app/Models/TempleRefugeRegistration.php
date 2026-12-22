<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempleRefugeRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_refuge_registrations';

    protected $fillable = [
        'slug',
        'period_id',
        'buddhist_id',
        'full_name',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'address',
        'desired_dharma_name',
        'assigned_dharma_name',
        'refuge_master',
        'certificate_number',
        'ceremony_date',
        'status',
        'note',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'period_id' => 'integer',
            'buddhist_id' => 'integer',
            'date_of_birth' => 'date',
            'ceremony_date' => 'date',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Buddhist, TempleRefugeRegistration>
     */
    public function buddhist(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'buddhist_id', 'id');
    }

    /**
     * @return BelongsTo<User, TempleRefugeRegistration>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<TempleRefugePeriod, TempleRefugeRegistration>
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(TempleRefugePeriod::class, 'period_id', 'id');
    }

    /**
     * @return BelongsTo<User, TempleRefugeRegistration>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model): void {
            /** @var TempleRefugeRegistration $model */
            if (empty($model->slug) && ! empty($model->full_name)) {
                $model->slug = generateSlug($model, $model->full_name);
            } elseif (! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            }
        });

        static::updating(function (Model $model): void {
            /** @var TempleRefugeRegistration $model */
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            } elseif ($model->isDirty('full_name') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generateSlug($model, $model->full_name);
            }
        });
    }
}
