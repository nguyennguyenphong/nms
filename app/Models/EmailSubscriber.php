<?php

namespace App\Models;

use Database\Factories\EmailSubscriberFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class EmailSubscriber
 *
 * @property int $id
 * @property string $email
 * @property string $name
 * @property string|null $phone
 * @property int|null $buddhist_id
 * @property int|null $user_id
 * @property string $subscription_type
 * @property array<int, string>|null $subscribed_types
 * @property string $frequency
 * @property string $status
 * @property string $locale
 * @property string|null $verification_token
 * @property string|null $unsubscribe_token
 * @property Carbon|null $verified_at
 * @property Carbon|null $last_sent_at
 * @property Carbon $subscribed_at
 * @property Carbon|null $unsubscribed_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read PermissionModel $permissionModel
 * @property-read Buddhist|null $buddhist
 * @property-read User|null $user
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class EmailSubscriber extends Model
{
    /** @use HasFactory<EmailSubscriberFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'email_subscribers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'name',
        'phone',
        'buddhist_id',
        'user_id',
        'subscription_type',
        'subscribed_types',
        'frequency',
        'status',
        'locale',
        'verification_token',
        'unsubscribe_token',
        'verified_at',
        'last_sent_at',
        'subscribed_at',
        'unsubscribed_at',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'verification_token',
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
            'buddhist_id' => 'integer',
            'user_id' => 'integer',
            'subscribed_types' => 'array',
            'verified_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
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
     * Get the linked Buddhist profile.
     * Safe fallback guaranteed via onDelete('set null').
     *
     * @return BelongsTo<Buddhist, EmailSubscriber>
     */
    public function buddhist(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'buddhist_id', 'id');
    }

    /**
     * Get the linked system user account.
     * Safe fallback guaranteed via onDelete('set null').
     *
     * @return BelongsTo<User, EmailSubscriber>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the user who manually added this subscriber (if applicable).
     *
     * @return BelongsTo<User, EmailSubscriber>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user who last updated this subscriber's records.
     *
     * @return BelongsTo<User, EmailSubscriber>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /* =======================================================
     | SCOPES (Index Alignment & Mailing Cron)
     |=======================================================*/

    /**
     * Scope a query to get only verified subscribers.
     */
    public function scopeVerified(Builder $query): Builder
    {
        return $query->whereNotNull('verified_at');
    }

    /* =======================================================
     | DOMAIN UTILITIES (Mailing Lifecycle Helpers)
     |=======================================================*/

    /**
     * Mark the subscriber as verified (Double Opt-In process completion).
     */
    public function markAsVerified(): bool
    {
        return $this->forceFill([
            'status' => 'active',
            'verification_token' => null,
            'verified_at' => now(),
        ])->save();
    }

    /**
     * Determine whether the subscriber opted in to receive a given content type.
     */
    public function wantsContentType(string $type): bool
    {
        if ($this->subscription_type === 'all') {
            return true;
        }

        $types = is_array($this->subscribed_types) ? $this->subscribed_types : [];
        if ($types !== []) {
            return in_array($type, $types, true);
        }

        if ($this->subscription_type === 'weekly') {
            return in_array($type, ['notifications', 'events', 'news'], true);
        }

        return $this->subscription_type === $type;
    }

    /**
     * Safely process an unsubscription request.
     */
    public function processUnsubscribe(): bool
    {
        return $this->forceFill([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ])->save();
    }

    /**
     * Update the campaign delivery timestamp natively.
     */
    public function touchLastSent(): bool
    {
        return $this->forceFill([
            'last_sent_at' => now(),
        ])->save();
    }
}
