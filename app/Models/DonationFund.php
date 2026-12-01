<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * DonationFund Eloquent Model.
 * Represents a donation fund entity in the database.
 */
class DonationFund extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'donation_funds';

    protected $fillable = [
        'code',
        'slug',
        'fund_name',
        'description',
        'goal_amount',
        'raised_amount',
        'start_date',
        'end_date',
        'is_active',
        'display_order',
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
            'goal_amount' => 'decimal:2',
            'raised_amount' => 'decimal:2',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'is_active' => 'integer',
            'display_order' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    /**
     * Get donations belonging to this fund.
     *
     * @return HasMany
     */
    public function donations()
    {
        return $this->hasMany(Donation::class, 'fund_id');
    }

    /**
     * Get disbursements belonging to this fund.
     *
     * @return HasMany
     */
    public function disbursements()
    {
        return $this->hasMany(TempleDisbursement::class, 'fund_id');
    }

    /**
     * Get the user who created this fund.
     *
     * @return BelongsTo
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this fund.
     *
     * @return BelongsTo
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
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

            if (empty($model->slug) && ! empty($model->fund_name)) {
                $model->slug = generate_unique_slug($model, $model->fund_name);
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('fund_name') && empty($model->slug)) {
                $model->slug = generate_unique_slug($model, $model->fund_name);
            }
        });
    }
}
