<?php

namespace App\Models;

use Database\Factories\ContentSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;

/**
 * Class ContentSetting
 *
 * @property int $id
 * @property string $content_type Polymorphic model type class path
 * @property int $content_id Polymorphic target identifier
 * @property int $status 0: Draft, 1: Published, 2: Archived, 3: Deleted, 4: Scheduled, 5: Pending Review, 6: Rejected
 * @property int $sort_order
 * @property int $is_public 0: Private, 1: Public
 * @property int $is_featured 0: Not Featured, 1: Featured
 * @property int $is_breaking 0: Not Breaking, 1: Breaking
 * @property int $is_repeated 0: Not Repeated, 1: Repeated
 * @property int $allow_comment 0: Disabled, 1: Enabled
 * @property int $allow_share 0: Disabled, 1: Enabled
 * @property int $allow_download 0: Disabled, 1: Enabled
 * @property int $allow_print 0: Disabled, 1: Enabled
 * @property string $notification_method
 * @property string $slug Unique route identifier per permission model
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property string|null $og_image
 * @property string|null $canonical_url
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read Model|null $content Owner polymorphic entity model instance
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class ContentSetting extends Model
{
    /** @use HasFactory<ContentSettingFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'content_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'content_type',
        'content_id',
        'status',
        'sort_order',
        'is_public',
        'is_featured',
        'is_breaking',
        'is_repeated',
        'allow_comment',
        'allow_share',
        'allow_download',
        'allow_print',
        'notification_method',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'canonical_url',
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
            'content_id' => 'integer',
            'status' => 'integer',
            'sort_order' => 'integer',
            'is_public' => 'boolean',    // Cast tinyInteger(0/1) to strict PHP boolean
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'is_repeated' => 'boolean',
            'allow_comment' => 'boolean',
            'allow_share' => 'boolean',
            'allow_download' => 'boolean',
            'allow_print' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | STATUS CONSTANTS (Domain Operational Enumeration)
     |=======================================================*/
    public const STATUS_DRAFT = 0;

    public const STATUS_PUBLISHED = 1;

    public const STATUS_ARCHIVED = 2;

    public const STATUS_DELETED = 3;

    public const STATUS_SCHEDULED = 4;

    public const STATUS_PENDING_REVIEW = 5;

    public const STATUS_REJECTED = 6;

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Fetch the dynamic multi-tenant entity target (e.g., Post, Event, Course).
     * Maps perfectly to 'uq_content_settings_polymorphic' composite unique barrier.
     *
     * @return MorphTo<Model, ContentSetting>
     */
    public function content(): MorphTo
    {
        return $this->morphTo('content', 'content_type', 'content_id');
    }

    /**
     * Audit Trail: Get user who configured these layout rules.
     *
     * @return BelongsTo<User, ContentSetting>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Audit Trail: Get user who adjusted the publication metadata last.
     *
     * @return BelongsTo<User, ContentSetting>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | DOMAIN LOGIC UTILITIES (State and Feature Accessors)
     |=======================================================*/

    /**
     * Check if the current payload layout is verified active for viewing.
     */
    public function isLive(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->is_public;
    }

    /**
     * Build SEO compliant meta markup array block dynamically.
     *
     * @return array<string, string|null>
     */
    public function getSeoMetadata(string $fallbackTitle = '', ?string $fallbackDesc = null): array
    {
        $fallbackDesc = $fallbackDesc ?? App::getLabel();

        return [
            'title' => $this->meta_title ?: $fallbackTitle,
            'description' => $this->meta_description ?: substr(strip_tags($fallbackDesc), 0, 160),
            'keywords' => $this->meta_keywords,
            'og_image' => $this->og_image,
            'canonical' => $this->canonical_url ?: url($this->slug),
        ];
    }
}
