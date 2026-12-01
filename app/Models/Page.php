<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pages';

    protected $fillable = [
        'code',
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'is_active',
        'is_system',
        'version',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'integer',
            'is_system' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }
}
