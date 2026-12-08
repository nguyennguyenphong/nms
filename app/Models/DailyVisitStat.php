<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property Carbon $stat_date
 * @property int $pageviews
 * @property int $unique_visitors
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class DailyVisitStat extends Model
{
    protected $table = 'daily_visit_stats';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'stat_date',
        'pageviews',
        'unique_visitors',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stat_date' => 'date',
            'pageviews' => 'integer',
            'unique_visitors' => 'integer',
        ];
    }
}
