<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerTeam extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'volunteer_teams';

    protected $fillable = [
        'code',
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
            'is_active' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
