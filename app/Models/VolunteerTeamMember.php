<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerTeamMember extends Model
{
    use HasFactory;

    protected $table = 'volunteer_team_members';

    protected $fillable = [
        'team_id',
        'buddhist_id',
        'joined_at',
        'left_at',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'team_id' => 'integer',
            'buddhist_id' => 'integer',
            'joined_at' => 'date',
            'left_at' => 'date',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<VolunteerTeam, VolunteerTeamMember>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(VolunteerTeam::class, 'team_id', 'id');
    }

    /**
     * @return BelongsTo<Buddhist, VolunteerTeamMember>
     */
    public function buddhist(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'buddhist_id', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerTeamMember>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerTeamMember>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
