<?php

namespace App\Models;

use Database\Factories\TempleMediaFolderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class MediaFolder
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string $slug
 * @property string $path Materialized path or logical path string (e.g., "/documents/images/")
 * @property string|null $description
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleMediaFolder|null $parent
 * @property-read Collection<int, TempleMediaFolder> $children
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleMediaFolder extends Model
{
    /** @use HasFactory<TempleMediaFolderFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'media_folders';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'parent_id',
        'name',
        'slug',
        'path',
        'description',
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
            'parent_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS (Self-Referencing / Directory Tree)
     |=======================================================*/

    /**
     * Get the direct parent folder of the current folder.
     *
     * @return BelongsTo<TempleMediaFolder, TempleMediaFolder>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    /**
     * Get immediate sub-folders within this folder.
     *
     * @return HasMany<TempleMediaFolder, TempleMediaFolder>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('name', 'asc');
    }

    /**
     * Recursive relationship to eager-load the entire sub-folder tree.
     * Optimizes multi-level nested folder structures to avoid N+1 query overhead.
     *
     * @return HasMany<TempleMediaFolder, TempleMediaFolder>
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Get the user who created this folder.
     *
     * @return BelongsTo<User, TempleMediaFolder>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this folder.
     *
     * @return BelongsTo<User, TempleMediaFolder>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization)
     |=======================================================*/

    /**
     * Scope a query to find folders inside a specific subtree using the path prefix.
     * Highly optimized for "search inside this folder and all its subfolders" logic.
     * Aligns perfectly with 'idx_media_folders_path_prefix' index.
     */
    public function scopeInPath(Builder $query, string $pathPrefix): Builder
    {
        // Ensures exact prefix search matching the index mechanism (e.g., "/documents/%")
        return $query->where('path', 'like', rtrim($pathPrefix, '/').'/%');
    }

    /* =======================================================
     | MODEL EVENTS / AUTOMATION
     |=======================================================*/

    /**
     * The "booted" method of the model.
     * Automates the logical 'path' calculation before saving to the database.
     */
    protected static function booted(): void
    {
        static::creating(function (TempleMediaFolder $folder) {
            if (empty($folder->code)) {
                $folder->code = generate_external_code($folder, 'code');
            }
        });

        static::saving(function (TempleMediaFolder $folder) {
            if ($folder->parent_id) {
                // Eagerly grab parent path or fetch from database if not loaded
                $parent = $folder->parent ?? self::query()->find($folder->parent_id);
                if ($parent) {
                    $folder->path = rtrim($parent->path, '/').'/'.$folder->slug;
                }
            } else {
                // Root folders always sit at the base slug path
                $folder->path = '/'.$folder->slug;
            }
        });
    }
}
