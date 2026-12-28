<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'faqs';

    protected $fillable = [
        'slug',
        'category',
        'question',
        'answer',
        'asker_name',
        'asker_email',
        'is_featured',
        'show_on_website',
        'send_email_on_answer',
        'is_active',
        'display_order',
        'answered_at',
        'email_sent_at',
        'answered_by',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'show_on_website' => 'boolean',
            'send_email_on_answer' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'answered_at' => 'datetime',
            'email_sent_at' => 'datetime',
            'answered_by' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
