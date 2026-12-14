<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Jobs;

use App\Modules\Admin\Application\Services\Analytics\SiteTrafficService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecordPublicVisitJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $visitorHash,
        public readonly string $visitedAtIso,
    ) {}

    public function handle(SiteTrafficService $siteTrafficService): void
    {
        $siteTrafficService->recordVisit(
            visitorHash: $this->visitorHash,
            visitedAt: CarbonImmutable::parse($this->visitedAtIso),
        );
    }
}
