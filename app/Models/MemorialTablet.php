<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemorialTablet extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'memorial_tablets';

    protected $fillable = [
        'code',
        'tablet_type',
        'registrant_buddhist_id',
        'subject_name',
        'dharma_name',
        'date_of_birth',
        'date_of_death',
        'relationship',
        'location_in_hall',
        'start_date',
        'end_date',
        'fee_donation_id',
        'status',
        'note',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'registrant_buddhist_id' => 'integer',
            'date_of_birth' => 'datetime',
            'date_of_death' => 'datetime',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'fee_donation_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
