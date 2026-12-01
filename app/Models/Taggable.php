<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * Class Taggable
 *
 * @property int $id
 * @property int $tag_id
 * @property string $taggable_type Polymorphic model type class path
 * @property int $taggable_id Polymorphic target identifier
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read TempleTag $tag
 * @property-read Model|null $taggable Attached target entity instance
 */
class Taggable extends Pivot
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'taggables';

    /**
     * Indicates if the IDs are auto-incrementing.
     * Since migration defines bigIncrements('id'), this must be true.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tag_id',
        'taggable_type',
        'taggable_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tag_id' => 'integer',
            'taggable_id' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the master tag entity definition.
     * Hard-wired via onDelete('cascade') structural database rules.
     *
     * @return BelongsTo<TempleTag, Taggable>
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(TempleTag::class, 'tag_id', 'id');
    }

    /**
     * Fetch the multi-tenant targeted resource entity owning this tag attachment.
     * Maps directly to 'idx_taggables_polymorphic_query' optimization path.
     *
     * @return MorphTo<Model, Taggable>
     */
    public function taggable(): MorphTo
    {
        return $this->morphTo('taggable', 'taggable_type', 'taggable_id');
    }

    /* =======================================================
     | SCOPES (Index-Optimized Core Engines)
     |=======================================================*/

    /**
     * Scope a query to isolate items bound to a specific polymorphic parent.
     * Exploits 'idx_taggables_polymorphic_query' compound index strategy entirely.
     *
     * @param  string  $morphableType  Class path or registered morph map key
     * @param  int  $morphableId  Target entity primary key
     */
    public function scopeForEntity(Builder $query, string $morphableType, int $morphableId): Builder
    {
        return $query->where('taggable_type', $morphableType)
            ->where('taggable_id', $morphableId);
    }
}
