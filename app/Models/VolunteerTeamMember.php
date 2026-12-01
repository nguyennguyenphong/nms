<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'team_id' => 'integer',
            'buddhist_id' => 'integer',
            'joined_at' => 'datetime',
            'left_at' => 'datetime',
            'is_active' => 'boolean',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
