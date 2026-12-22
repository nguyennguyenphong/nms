<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class TempleRefugePeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_refuge_periods';

    protected $fillable = [
        'slug',
        'title',
        'ceremony_date',
        'registration_start_at',
        'registration_end_at',
        'max_participants',
        'refuge_master',
        'location',
        'description',
        'is_open',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'ceremony_date' => 'date',
            'registration_start_at' => 'datetime',
            'registration_end_at' => 'datetime',
            'max_participants' => 'integer',
            'is_open' => 'boolean',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<TempleRefugeRegistration, TempleRefugePeriod>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(TempleRefugeRegistration::class, 'period_id', 'id');
    }

    /**
     * @return BelongsTo<User, TempleRefugePeriod>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, TempleRefugePeriod>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function scopeCurrentlyOpen(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where('is_open', true)
            ->whereDate('ceremony_date', '>=', $now->toDateString())
            ->where(static function (Builder $nested) use ($now): void {
                $nested->whereNull('registration_start_at')
                    ->orWhere('registration_start_at', '<=', $now);
            })
            ->where(static function (Builder $nested) use ($now): void {
                $nested->whereNull('registration_end_at')
                    ->orWhere('registration_end_at', '>=', $now);
            });
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model): void {
            /** @var TempleRefugePeriod $model */
            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = generateSlug($model, $model->title);
            } elseif (! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            }
        });

        static::updating(function (Model $model): void {
            /** @var TempleRefugePeriod $model */
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generateSlug($model, $model->slug);
            } elseif ($model->isDirty('title') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generateSlug($model, $model->title);
            }
        });
    }
}
