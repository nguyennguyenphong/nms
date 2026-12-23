<?php

namespace App\Models;

use Database\Factories\BuddhistFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Class Buddhist
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $dharma_name
 * @property string $full_name
 * @property Carbon|null $date_of_birth
 * @property int|null $gender 1: Male, 2: Female, 3: Other
 * @property string|null $address
 * @property Carbon|null $refuge_date
 * @property string|null $refuge_certificate_number
 * @property string|null $occupation
 * @property string|null $education_level
 * @property array|null $volunteer_skills
 * @property string|null $url_qualification
 * @property bool $member_status
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $created_by
 * @property int $updated_by
 * @property-read User $user
 * @property-read User $creator
 * @property-read User $updater
 */
class Buddhist extends Model
{
    /** @use HasFactory<BuddhistFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'buddhists';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'dharma_name',
        'full_name',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'ward',
        'has_taken_refuge',
        'refuge_date',
        'refuge_master',
        'refuge_certificate_number',
        'occupation',
        'education_level',
        'volunteer_skills',
        'url_qualification',
        'member_status',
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
            'user_id' => 'integer',
            'gender' => 'string',
            'volunteer_skills' => 'array', // Automatic JSON conversion for text field
            'has_taken_refuge' => 'boolean',
            'member_status' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'date_of_birth' => 'date:Y-m-d',
            'refuge_date' => 'date:Y-m-d',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /* =======================================================
     | RELATIONSHIPS
     |=======================================================*/

    /**
     * Get the core user account associated with this Buddhist profile.
     *
     * @return BelongsTo<User, Buddhist>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the staff member who registered this profile.
     *
     * @return BelongsTo<User, Buddhist>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the staff member who last updated this profile.
     *
     * @return BelongsTo<User, Buddhist>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * @return HasMany<VolunteerTeamMember, Buddhist>
     */
    public function volunteerTeamMemberships(): HasMany
    {
        return $this->hasMany(VolunteerTeamMember::class, 'buddhist_id', 'id');
    }

    /**
     * @return HasMany<VolunteerAssignment, Buddhist>
     */
    public function volunteerAssignments(): HasMany
    {
        return $this->hasMany(VolunteerAssignment::class, 'buddhist_id', 'id');
    }

    /* =======================================================
     | SCOPES (Filtering)
     |=======================================================*/

    /**
     * Scope a query to only include active profiles.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to find a Buddhist by their designated gender.
     */
    public function scopeGender(Builder $query, int $gender): Builder
    {
        return $query->where('gender', $gender);
    }

    /* =======================================================
     | ACCESSORS & MUTATORS (Domain Helpers)
     |=======================================================*/

    /**
     * Get the display name prioritized by Dharma Name if available.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->dharma_name
            ? "{$this->full_name} ({$this->dharma_name})"
            : $this->full_name;
    }
}
