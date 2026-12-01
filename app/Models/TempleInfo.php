<?php

namespace App\Models;

use Database\Factories\TempleInfoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleInfo
 *
 * @property int $id
 * @property string $code
 * @property string $slug
 * @property string $name
 * @property string $slogan
 * @property string $address
 * @property int|null $founding_year
 * @property string|null $description
 * @property string|null $history
 * @property string|null $open_hours
 * @property string|null $close_hours
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $contact_person
 * @property string|null $facebook_url
 * @property string|null $youtube_url
 * @property string|null $tiktok_url
 * @property string|null $zalo_url
 * @property string|null $map_embedded
 * @property float|null $map_longitude
 * @property float|null $map_latitude
 * @property string|null $future_direction_title
 * @property string|null $orientation_content
 * @property string|null $orientation_slogan
 * @property string|null $bank_account_name
 * @property string|null $bank_account_number
 * @property string|null $bank_name
 * @property string|null $tax_code
 * @property string $logo
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleInfo extends Model
{
    /** @use HasFactory<TempleInfoFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_info';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'slug',
        'name',
        'slogan',
        'address',
        'founding_year',
        'description',
        'history',
        'open_hours',
        'close_hours',
        'phone',
        'email',
        'contact_person',
        'facebook_url',
        'youtube_url',
        'tiktok_url',
        'zalo_url',
        'map_embedded',
        'map_longitude',
        'map_latitude',
        'future_direction_title',
        'orientation_content',
        'orientation_slogan',
        'bank_account_name',
        'bank_account_number',
        'bank_name',
        'tax_code',
        'logo',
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
            'founding_year' => 'integer',
            'map_longitude' => 'float',
            'map_latitude' => 'float',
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
     * Get the user who created this temple info record.
     *
     * @return BelongsTo<User, TempleInfo>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this temple info record.
     *
     * @return BelongsTo<User, TempleInfo>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Filtering & Query Optimization)
     |=======================================================*/

    /**
     * Scope a query to find temple info by its unique slug.
     * Utilizes the 'uq_temple_info_slug' unique index.
     */
    public function scopeBySlug(Builder $query, string $slug): Builder
    {
        return $query->where('slug', $slug);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->name)) {
                $model->slug = generate_unique_slug($model, $model->name);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->name);
            }
        });
    }
}
