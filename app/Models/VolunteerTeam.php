<?php

namespace App\Models;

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
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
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
