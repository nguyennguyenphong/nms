<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TempleWebAnnouncementRecipient extends Model
{
    use HasFactory;

    protected $table = 'temple_web_announcement_recipients';

    protected $fillable = [
        'announcement_id',
        'user_id',
        'delivery_channel',
        'delivered_at',
        'read_at',
        'dismissed_at',
    ];

    protected function casts(): array
    {
        return [
            'announcement_id' => 'integer',
            'user_id' => 'integer',
            'delivered_at' => 'datetime',
            'read_at' => 'datetime',
            'dismissed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<TempleWebAnnouncement, TempleWebAnnouncementRecipient>
     */
    public function announcement(): BelongsTo
    {
        return $this->belongsTo(TempleWebAnnouncement::class, 'announcement_id', 'id');
    }

    /**
     * @return BelongsTo<User, TempleWebAnnouncementRecipient>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
