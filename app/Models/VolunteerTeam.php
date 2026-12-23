<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerTeam extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'volunteer_teams';

    protected $fillable = [
        'slug',
        'team_name',
        'description',
        'leader_id',
        'is_active',
        'is_registration_open',
        'registration_opens_at',
        'registration_closes_at',
        'max_members',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'leader_id' => 'integer',
            'is_active' => 'boolean',
            'is_registration_open' => 'boolean',
            'registration_opens_at' => 'datetime',
            'registration_closes_at' => 'datetime',
            'max_members' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<VolunteerTeam>  $query
     * @return Builder<VolunteerTeam>
     */
    public function scopeCurrentlyOpenRegistration(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where('is_registration_open', true)
            ->where(static function (Builder $q) use ($now): void {
                $q->whereNull('registration_opens_at')
                    ->orWhere('registration_opens_at', '<=', $now);
            })
            ->where(static function (Builder $q) use ($now): void {
                $q->whereNull('registration_closes_at')
                    ->orWhere('registration_closes_at', '>=', $now);
            });
    }

    public function isCurrentlyOpenForRegistration(): bool
    {
        if (! $this->is_active || ! $this->is_registration_open) {
            return false;
        }

        $now = now();
        $opensOk = $this->registration_opens_at === null || $this->registration_opens_at->lte($now);
        $closesOk = $this->registration_closes_at === null || $this->registration_closes_at->gte($now);

        return $opensOk && $closesOk;
    }

    /**
     * @return BelongsTo<Buddhist, VolunteerTeam>
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'leader_id', 'id');
    }

    /**
     * @return HasMany<VolunteerTeamMember, VolunteerTeam>
     */
    public function members(): HasMany
    {
        return $this->hasMany(VolunteerTeamMember::class, 'team_id', 'id');
    }

    /**
     * @return HasMany<VolunteerAssignment, VolunteerTeam>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(VolunteerAssignment::class, 'team_id', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerTeam>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerTeam>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
