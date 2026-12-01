<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CacheLock
 *
 * Eloquent model representing Laravel's database cache locks table.
 *
 * @property string $key
 * @property string $owner
 * @property int $expiration
 *
 * @method static Builder|CacheLock active()
 * @method static Builder|CacheLock expired()
 */
class CacheLock extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cache_locks';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'key';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'owner',
        'expiration',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expiration' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active cache locks.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('expiration', '>=', time());
    }

    /**
     * Scope a query to only include expired cache locks.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expiration', '<', time());
    }

    /**
     * Determine if the cache lock has expired.
     */
    public function isExpired(): bool
    {
        return $this->expiration < time();
    }
}
