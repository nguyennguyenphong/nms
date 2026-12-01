<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a Buddhist donation / offering transaction.
 *
 * @property int $id
 * @property string $code
 * @property int $fund_id
 * @property int|null $buddhist_id
 * @property string $donor_name
 * @property string|null $donor_phone
 * @property string|null $donor_email
 * @property int $is_anonymous
 * @property float $amount
 * @property string $currency
 * @property string $payment_method
 * @property string|null $payment_reference
 * @property string|null $dedication_note
 * @property int|null $related_event_id
 * @property int|null $charity_activity_id
 * @property string $status
 * @property Carbon|null $confirmed_at
 * @property int|null $confirmed_by
 * @property int $receipt_issued
 * @property string|null $receipt_url
 * @property int $version
 * @property Carbon|null $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read DonationFund $fund
 * @property-read Buddhist|null $buddhist
 * @property-read TempleEvent|null $relatedEvent
 * @property-read CharityActivity|null $charityActivity
 * @property-read User|null $confirmedBy
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class Donation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'donations';

    protected $fillable = [
        'code',
        'fund_id',
        'buddhist_id',
        'donor_name',
        'donor_phone',
        'donor_email',
        'is_anonymous',
        'amount',
        'currency',
        'payment_method',
        'payment_reference',
        'dedication_note',
        'related_event_id',
        'charity_activity_id',
        'status',
        'confirmed_at',
        'confirmed_by',
        'receipt_issued',
        'receipt_url',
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
            'amount' => 'float',
            'fund_id' => 'integer',
            'buddhist_id' => 'integer',
            'is_anonymous' => 'integer',
            'related_event_id' => 'integer',
            'charity_activity_id' => 'integer',
            'confirmed_at' => 'datetime',
            'confirmed_by' => 'integer',
            'receipt_issued' => 'integer',
            'version' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    /**
     * Relationship to the targeted DonationFund.
     */
    public function fund(): BelongsTo
    {
        return $this->belongsTo(DonationFund::class, 'fund_id');
    }

    /**
     * Optional relationship to the registered Buddhist member profile.
     */
    public function buddhist(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'buddhist_id');
    }

    /**
     * Optional relationship to a specific TempleEvent.
     */
    public function relatedEvent(): BelongsTo
    {
        return $this->belongsTo(TempleEvent::class, 'related_event_id');
    }

    /**
     * Optional relationship to a CharityActivity campaign.
     */
    public function charityActivity(): BelongsTo
    {
        return $this->belongsTo(CharityActivity::class, 'charity_activity_id');
    }

    /**
     * Relationship to the User who verified / confirmed the donation.
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /**
     * Relationship to the User who recorded the donation.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Relationship to the User who last updated the donation.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * Summary of boot
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Model $model) {
            if (empty($model->code)) {
                $model->code = generate_external_code($model, 'code');
            }
            if (empty($model->version)) {
                $model->version = 1;
            }
        });
    }
}
