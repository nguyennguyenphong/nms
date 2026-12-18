<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempleWebAnnouncement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temple_web_announcements';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'priority',
        'is_pinned',
        'view_count',
        'status',
        'publish_start',
        'publish_end',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'view_count' => 'integer',
            'publish_start' => 'datetime',
            'publish_end' => 'datetime',
            'created_by' => 'integer',
            'updated_by' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, TempleWebAnnouncement>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * @return BelongsTo<User, TempleWebAnnouncement>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
