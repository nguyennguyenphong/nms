<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'volunteer_assignments';

    protected $fillable = [
        'code',
        'team_id',
        'event_id',
        'buddhist_id',
        'task_description',
        'shift_start',
        'shift_end',
        'status',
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
            'event_id' => 'integer',
            'buddhist_id' => 'integer',
            'shift_start' => 'datetime',
            'shift_end' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
