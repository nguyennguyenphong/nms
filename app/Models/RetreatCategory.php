<?php

namespace App\Models;

use Database\Factories\RetreatCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class RetreatCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'retreat_categories';

    protected $fillable = [
        'code',
        'slug',
        'retreat_category_name',
        'display_order',
        'is_active',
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
            'is_active' => 'integer',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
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

    public function retreats(): HasMany
    {
        return $this->hasMany(TempleRetreat::class, 'retreat_category_id', 'id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->retreat_category_name)) {
                $model->slug = generate_unique_slug($model, $model->retreat_category_name);
            } elseif (! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = Str::slug($model->slug);
            } elseif ($model->isDirty('retreat_category_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->retreat_category_name);
            }
        });
    }
}
