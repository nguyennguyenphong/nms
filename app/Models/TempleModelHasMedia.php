<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * Class ModelHasMedia
 *
 * @property int $id
 * @property int $media_id
 * @property string $model_type
 * @property int $model_id
 * @property string $collection_name
 * @property string|null $name
 * @property int $order_column
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read TempleMedia $media
 * @property-read Model|null $model
 */
class TempleModelHasMedia extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'model_has_media';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'media_id',
        'model_type',
        'model_id',
        'collection_name',
        'name',
        'order_column',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'media_id' => 'integer',
            'model_id' => 'integer',
            'order_column' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /* =======================================================
     | POLYMORPHIC RELATION
     |=======================================================*/

    /**
     * Get the owning target model (TempleNews, TempleEvent, Retreat, etc.).
     *
     * @return MorphTo<Model, TempleModelHasMedia>
     */
    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the core temple media record attached to this pivot layer.
     *
     * @return BelongsTo<TempleMedia, TempleModelHasMedia>
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(TempleMedia::class, 'media_id', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Sequence Order)
     |=======================================================*/

    /**
     * Scope a query to fetch media items for a specific model instance.
     * Aligns perfectly with 'idx_model_has_media_query' composite index.
     *
     * @param  Model  $subject  Target model instance
     * @param  string|null  $collection  Name of the collection (e.g. 'gallery', 'documents')
     */
    public function scopeForModel(Builder $query, Model $subject, ?string $collection = null): Builder
    {
        $query->where('model_type', $subject->getMorphClass())
            ->where('model_id', $subject->getKey());

        if ($collection !== null) {
            $query->where('collection_name', $collection);
        }

        return $query->orderBy('order_column', 'asc');
    }

    /* =======================================================
     | UTILITIES (Reordering Sequences)
     |=======================================================*/

    /**
     * Reposition the current asset order within its collection.
     */
    public function updateOrder(int $newOrder): bool
    {
        $this->order_column = $newOrder;

        return $this->save();
    }
}
