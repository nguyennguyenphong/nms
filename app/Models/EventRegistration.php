<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'event_registrations';

    protected $fillable = [
        'code',
        'registrable_type',
        'registrable_id',
        'buddhist_id',
        'full_name',
        'phone',
        'email',
        'number_of_guests',
        'special_request',
        'status',
        'approved_by',
        'approved_at',
        'checked_in_at',
        'payment_required',
        'donation_id',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'registrable_id' => 'integer',
            'buddhist_id' => 'integer',
            'number_of_guests' => 'integer',
            'approved_by' => 'integer',
            'approved_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'payment_required' => 'integer',
            'donation_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
