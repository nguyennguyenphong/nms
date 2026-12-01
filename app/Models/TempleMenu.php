<?php

namespace App\Models;

use Database\Factories\TempleMenuFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleMenu
 *
 * @property int $id
 * @property string $code Unique code for the menu item
 * @property array $title JSON object containing localized titles
 * @property string|null $slug
 * @property string|null $link
 * @property string|null $icon
 * @property string $target
 * @property string $visibility
 * @property int|null $parent_id
 * @property int $order
 * @property int $depth
 * @property string $guard_name
 * @property string $type
 * @property int|null $reference_id
 * @property bool $is_active
 * @property bool $is_system
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleMenu|null $parent
 * @property-read Collection<int, TempleMenu> $children
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleMenu extends Model
{
    /** @use HasFactory<TempleMenuFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_menus';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'title',
        'slug',
        'link',
        'icon',
        'target',
        'visibility',
        'parent_id',
        'display_order',
        'depth',
        'guard_name',
        'type',
        'reference_id',
        'is_active',
        'is_system',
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
            'title' => 'array', // Cast JSON to array for easy multilingual handling
            'parent_id' => 'integer',
            'display_order' => 'integer',
            'depth' => 'integer',
            'reference_id' => 'integer',
            'is_active' => 'boolean',
            'is_system' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS (Self-Referencing / Recursive Tree)
     |=======================================================*/

    /**
     * Get the immediate parent menu item.
     *
     * @return BelongsTo<TempleMenu, TempleMenu>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    /**
     * Get immediate children of this menu item.
     *
     * @return HasMany<TempleMenu, TempleMenu>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('display_order', 'asc');
    }

    /**
     * Recursive relation to load all nested generations of children.
     * Extremely powerful for eager loading entire tree structure in 1-2 queries.
     *
     * @return HasMany<TempleMenu, TempleMenu>
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Get the user who created this menu item.
     *
     * @return BelongsTo<User, TempleMenu>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this menu item.
     *
     * @return BelongsTo<User, TempleMenu>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Tree Optimization)
     |=======================================================*/

    /* =======================================================
     | MODEL EVENTS (System Guard Rails)
     |=======================================================*/

    /**
     * The "booted" method of the model.
     * Ensures core system menus cannot be deleted by users.
     */
    protected static function booted(): void
    {
        static::deleting(function (TempleMenu $menu) {
            if ($menu->is_system) {
                // Prevent hard/soft delete of system-critical rows
                return false;
            }
        });
    }

    /* =======================================================
     | ACCESSORS (Multilingual Localization Helper)
     |=======================================================*/

    /**
     * Get localized title based on application locale.
     * Fallback to 'vi' if current locale does not exist.
     */
    public function getLocalizedTitleAttribute(): string
    {
        $locale = app()->getLocale();

        return $this->title[$locale] ?? ($this->title['vi'] ?? '');
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }
        });
    }
}
