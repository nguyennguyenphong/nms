<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'volunteer_assignments';

    protected $fillable = [
        'slug',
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
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<VolunteerTeam, VolunteerAssignment>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(VolunteerTeam::class, 'team_id', 'id');
    }

    /**
     * @return BelongsTo<TempleEvent, VolunteerAssignment>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(TempleEvent::class, 'event_id', 'id');
    }

    /**
     * @return BelongsTo<Buddhist, VolunteerAssignment>
     */
    public function buddhist(): BelongsTo
    {
        return $this->belongsTo(Buddhist::class, 'buddhist_id', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerAssignment>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, VolunteerAssignment>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
