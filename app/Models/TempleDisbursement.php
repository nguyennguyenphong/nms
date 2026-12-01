<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Eloquent model representing a public charity or temple project expenditure / disbursement ledger record.
 *
 * @property int $id
 * @property string $code
 * @property int $fund_id
 * @property int|null $charity_activity_id
 * @property string $recipient_name
 * @property float $amount
 * @property string $purpose
 * @property Carbon|string $disbursed_at
 * @property string|null $receipt_image
 * @property string $status
 * @property int|null $approved_by
 * @property Carbon|null $deleted_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property-read DonationFund $fund
 * @property-read CharityActivity|null $charityActivity
 * @property-read User|null $approvedBy
 * @property-read User|null $creator
 * @property-read User|null $updater
 */
class TempleDisbursement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_disbursements';

    protected $fillable = [
        'code',
        'fund_id',
        'charity_activity_id',
        'recipient_name',
        'amount',
        'purpose',
        'disbursed_at',
        'receipt_image',
        'status',
        'approved_by',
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
            'charity_activity_id' => 'integer',
            'disbursed_at' => 'date',
            'approved_by' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    /**
     * Relationship to the donation fund.
     */
    public function fund(): BelongsTo
    {
        return $this->belongsTo(DonationFund::class, 'fund_id', 'id');
    }

    /**
     * Relationship to the charity activity (optional).
     */
    public function charityActivity(): BelongsTo
    {
        return $this->belongsTo(CharityActivity::class, 'charity_activity_id', 'id');
    }

    /**
     * Relationship to the user who approved this disbursement.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    /**
     * Relationship to the user who created this disbursement record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Relationship to the user who last updated this disbursement record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * Model boot handling for auto-generating code.
     */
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
