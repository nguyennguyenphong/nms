<?php

namespace App\Models;

use Database\Factories\TempleMediaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class TempleMedia
 *
 * @property int $id
 * @property int|null $folder_id
 * @property string $code Unique code for the media item
 * @property string $disk Storage disk (e.g., s3, local)
 * @property string $path Path to the media file
 * @property string $url Public URL to access the media file
 * @property string|null $thumbnail_url URL to the thumbnail image
 * @property string $file_name Name of the file
 * @property string $original_name Original name of the file
 * @property string $mime_type MIME type of the file
 * @property string $extension File extension
 * @property int $size File size in bytes
 * @property int|null $width Width of the image (if applicable)
 * @property int|null $height Height of the image (if applicable)
 * @property int|null $duration Duration of the media (if applicable)
 * @property string|null $alt_text Alternative text for accessibility
 * @property string|null $title Title for the media item
 * @property string|null $caption Caption for the media item
 * @property array|null $conversions JSON mapped responsive layout dynamic metadata
 * @property bool $is_public
 * @property bool $is_optimized
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read TempleMediaFolder|null $folder
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleMedia extends Model
{
    /** @use HasFactory<TempleMediaFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_media';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'folder_id',
        'code',
        'disk',
        'path',
        'url',
        'thumbnail_url',
        'file_name',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'width',
        'height',
        'duration',
        'alt_text',
        'title',
        'caption',
        'conversions',
        'is_public',
        'is_optimized',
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
            'folder_id' => 'integer',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'duration' => 'integer',
            'conversions' => 'array', // Native JSON Array casting
            'is_public' => 'boolean',
            'is_optimized' => 'boolean',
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
     * Get the virtual file manager folder where this media is structured.
     * Safe fallback guaranteed via onDelete('set null') structural database engine rules.
     *
     * @return BelongsTo<TempleMediaFolder, TempleMedia>
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(TempleMediaFolder::class, 'folder_id', 'id');
    }

    /**
     * Get the user who uploaded/created this media object.
     *
     * @return BelongsTo<User, TempleMedia>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last manipulated or saved this media item metadata.
     *
     * @return BelongsTo<User, TempleMedia>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Storage Queries)
     |=======================================================*/

    /**
     * Scope a query to filter only images using standard image wildcard prefix strings.
     */
    public function scopeImages(Builder $query): Builder
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    /**
     * Scope a query to filter only video assets.
     */
    public function scopeVideos(Builder $query): Builder
    {
        return $query->where('mime_type', 'like', 'video/%');
    }

    /* =======================================================
     | DOMAIN UTILITIES (Storage Asset Management Helpers)
     |=======================================================*/

    /**
     * Formats the raw byte size into human-readable notation (KB, MB, GB).
     */
    public function getHumanReadableSize(int $precision = 2): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision).' '.$units[$pow];
    }

    /**
     * Retrieve a specific dynamic converted image layout url path or fallback to original.
     * Useful for serving adaptive frontend images (<picture> tags or srcsets).
     *
     * @param  string  $conversionName  e.g., 'thumbnail', 'medium_large', 'webp'
     */
    public function getConversionUrl(string $conversionName): string
    {
        if ($this->conversions && isset($this->conversions[$conversionName])) {
            return $this->conversions[$conversionName]['url'] ?? $this->url;
        }

        return $this->url;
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
