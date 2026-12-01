<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class CharityActivity
 *
 * @property int $id
 * @property string $code
 * @property int|null $fund_id
 * @property string $type
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property string $content
 * @property string|null $start_date
 * @property string|null $end_date
 * @property float|null $target_amount
 * @property float $raised_amount
 * @property string|null $address
 * @property string $status
 * @property string|null $thumbnail
 * @property string|null $banner
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read DonationFund|null $fund
 * @property-read User|null $creator
 * @property-read User|null $updater
 * @property-read Collection<int, Donation> $donations
 * @property-read Collection<int, TempleDisbursement> $disbursements
 * @property-read ContentSetting|null $contentSetting
 * @property-read Collection<int, TempleModelHasMedia> $mediaAttachments
 * @property-read Collection<int, TempleTag> $tags
 */
class CharityActivity extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'charity_activities';

    protected $fillable = [
        'code',
        'fund_id',
        'type',
        'title',
        'slug',
        'description',
        'content',
        'start_date',
        'end_date',
        'target_amount',
        'raised_amount',
        'address',
        'status',
        'thumbnail',
        'banner',
        'version',
        'created_by',
        'updated_by',
    ];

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
            'fund_id' => 'integer',
            'target_amount' => 'decimal:2',
            'raised_amount' => 'decimal:2',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function fund(): BelongsTo
    {
        return $this->belongsTo(DonationFund::class, 'fund_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'charity_activity_id', 'id');
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(TempleDisbursement::class, 'charity_activity_id', 'id');
    }

    /**
     * Get the associated polymorphic content setting.
     *
     * @return MorphOne<ContentSetting, CharityActivity>
     */
    public function contentSetting(): MorphOne
    {
        return $this->morphOne(ContentSetting::class, 'content');
    }

    /**
     * Get all polymorphic media attachments.
     *
     * @return HasMany<TempleModelHasMedia>
     */
    public function mediaAttachments(): HasMany
    {
        return $this->hasMany(TempleModelHasMedia::class, 'model_id', 'id')
            ->where('model_type', self::class);
    }

    /**
     * Get all polymorphic tags associated with this charity activity.
     *
     * @return MorphToMany<TempleTag>
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(TempleTag::class, 'taggable', 'taggables', 'taggable_id', 'tag_id')
            ->withTimestamps();
    }

    /**
     * Boot the model to handle automatic code, slug, and version generation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->title)) {
                $model->slug = generate_unique_slug($model, $model->title);
            }

            if (empty($model->version)) {
                $model->version = 1;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('title') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->title);
            }
        });
    }
}
