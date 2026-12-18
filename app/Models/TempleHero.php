<?php

namespace App\Models;

use Database\Factories\TempleHeroFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleHero
 *
 * @property int $id
 * @property int $id Primary key for the hero section
 * @property int $menu_id
 * @property int $display_type
 * @property string $title
 * @property string $description
 * @property string|null $background_image
 * @property string $background_color
 * @property string $text_color
 * @property string|null $source_type
 * @property int|null $source_limit Number of items to display from the source
 * @property bool $is_active
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read TempleMenu $menu
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleHero extends Model
{
    /** @use HasFactory<TempleHeroFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_heroes';

    public const HERO_MODES = [
        'image_text',
        'color_text',
        'marquee_text',
        'marquee_image',
        'marquee_mixed',
        'carousel',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'menu_id',
        'display_type',
        'hero_mode',
        'title',
        'description',
        'background_image',
        'background_color',
        'text_color',
        'cta_text',
        'cta_link',
        'overlay_opacity',
        'marquee_speed',
        'autoplay_interval',
        'display_order',
        'items',
        'source_type',
        'source_limit',
        'is_active',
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
            'menu_id' => 'integer',
            'display_type' => 'integer',
            'overlay_opacity' => 'integer',
            'marquee_speed' => 'integer',
            'autoplay_interval' => 'integer',
            'display_order' => 'integer',
            'items' => 'array',
            'source_limit' => 'integer',
            'is_active' => 'boolean',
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
     * Get the menu page item associated with this hero section.
     *
     * @return BelongsTo<TempleMenu, TempleHero>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(TempleMenu::class, 'menu_id', 'id');
    }

    /**
     * Get the user who created this hero record.
     *
     * @return BelongsTo<User, TempleHero>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this hero record.
     *
     * @return BelongsTo<User, TempleHero>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
