<?php

namespace App\Models;

use Database\Factories\TempleNotificationTemplateFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Stringable;

/**
 * Class TempleNotificationTemplate
 *
 * @property int $id
 * @property string $name
 * @property string $code Unique code for the notification template
 * @property string $subject
 * @property string $channel
 * @property string|null $email_content
 * @property string|null $sms_content
 * @property string|null $push_content
 * @property string|null $in_app_content
 * @property array|null $variables Mapped template placeholder keys/descriptions
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read User $creator
 * @property-read User $updater
 */
class TempleNotificationTemplate extends Model
{
    /** @use HasFactory<TempleNotificationTemplateFactory> */
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'temple_notification_templates';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'description',
        'name',
        'code',
        'slug',
        'subject',
        'channel',
        'email_content',
        'sms_content',
        'push_content',
        'in_app_content',
        'variables',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * Model boot lifecycle hooks for automated attributes.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }

            if (empty($model->slug) && ! empty($model->name)) {
                $model->slug = generate_unique_slug($model, $model->name);
            } elseif (! empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->slug);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('slug') && ! empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->slug);
            } elseif ($model->isDirty('name') && (empty($model->slug) || ! $model->isDirty('slug'))) {
                $model->slug = generate_unique_slug($model, $model->name);
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'variables' => 'array', // Map JSON database type to native PHP array
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the user who registered this template into the system.
     *
     * @return BelongsTo<User, TempleNotificationTemplate>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last edited this template.
     *
     * @return BelongsTo<User, TempleNotificationTemplate>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Optimization & Dispatching Queries)
     |=======================================================*/

    /**
     * Scope a query to filter templates assigned to a specific delivery pipeline.
     *
     * @param  string  $channel  Context indicator (e.g. 'email', 'sms', 'push', 'all')
     */
    public function scopeForChannel(Builder $query, string $channel): Builder
    {
        return $query->where(function (Builder $channelQuery) use ($channel) {
            $channelQuery->where('channel', $channel)
                ->orWhere('channel', 'all');
        });
    }

    /* =======================================================
     | DOMAIN UTILITIES (Dynamic Template Parsing Engine)
     |=======================================================*/

    /**
     * Render the template contents dynamically by compiling provided payload placeholders.
     * Safe-guards parameters and applies fallbacks automatically.
     *
     * @param  string  $field  The content block type ('email_content', 'sms_content', etc.)
     * @param  array<string, mixed>  $payload  Context parameters (e.g., ['buddhist_name' => 'Tâm An'])
     */
    public function renderField(string $field, array $payload = []): string
    {
        if (! in_array($field, ['email_content', 'sms_content', 'push_content', 'in_app_content'], true)) {
            throw new InvalidArgumentException('Unsupported notification template content field: '.$field);
        }

        $rawContent = $this->getAttribute($field);

        if (empty($rawContent)) {
            return '';
        }

        // Loop and swap brackets placeholders natively (e.g., {{ buddhist_name }} -> 'Tâm An')
        $search = [];
        $replace = [];

        foreach ($payload as $key => $value) {
            if ($value === null || (! is_scalar($value) && ! $value instanceof Stringable)) {
                throw new InvalidArgumentException('Template values must be scalar or stringable.');
            }

            $search[] = '{{'.$key.'}}';
            $search[] = '{{ '.$key.' }}'; // Account for code spacing style tolerances
            $replacement = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            $replace[] = $replacement;
            $replace[] = $replacement;
        }

        return str_replace($search, $replace, $rawContent);
    }

    /**
     * Verifies if the supplied data array satisfies all template mandatory key attributes.
     * Prevents empty or malformed token notifications from leaking into the queue.
     *
     * @param  array<string, mixed>  $data
     */
    public function validatePayload(array $data): bool
    {
        if (empty($this->variables)) {
            return true;
        }

        foreach ($this->variables as $variable) {
            if (! array_key_exists($variable, $data)
                || $data[$variable] === null
                || $data[$variable] === ''
                || (! is_scalar($data[$variable]) && ! $data[$variable] instanceof Stringable)
            ) {
                return false;
            }
        }

        return true;
    }
}
