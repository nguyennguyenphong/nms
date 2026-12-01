<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrayerRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'prayer_requests';

    protected $fillable = [
        'code',
        'requester_buddhist_id',
        'requester_name',
        'requester_phone',
        'requester_email',
        'request_type',
        'content',
        'is_public',
        'status',
        'scheduled_date',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'requester_buddhist_id' => 'integer',
            'is_public' => 'integer',
            'scheduled_date' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
