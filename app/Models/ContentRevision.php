<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentRevision extends Model
{
    use HasFactory;

    protected $table = 'content_revisions';

    protected $fillable = [
        'revisionable_type',
        'revisionable_id',
        'version_number',
        'snapshot',
        'change_summary',
        'created_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'revisionable_id' => 'integer',
            'version_number' => 'integer',
            'created_by' => 'integer',
        ];
    }
}
