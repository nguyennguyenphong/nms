<?php

namespace App\Models;

use Database\Factories\TempleNewsCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleNewsCategory
 *
 * @property int $id
 * @property string $code Unique code for the news category, used for internal reference
 * @property string $news_category_name
 * @property string|null $description
 * @property bool $is_active
 * @property int $display_order
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleNewsCategory extends Model
{
    /** @use HasFactory<TempleNewsCategoryFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_news_categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'news_category_name',
        'slug',
        'description',
        'is_active',
        'display_order',
        'version',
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
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'version' => 'integer',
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
     * Get the user who created this news category record.
     *
     * @return BelongsTo<User, TempleNewsCategory>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this news category record.
     *
     * @return BelongsTo<User, TempleNewsCategory>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Optimization & Index Alignment)
     |=======================================================*/

    /**
     * Scope a query to only include active news categories.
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
            if (empty($model->slug) && ! empty($model->news_category_name)) {
                $model->slug = generate_unique_slug($model, $model->news_category_name);
            }
        });
    }
}
