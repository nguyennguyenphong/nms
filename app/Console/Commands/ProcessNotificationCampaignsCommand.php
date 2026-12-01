<?php

namespace App\Console\Commands;

use App\Modules\Admin\Application\Services\TempleNotificationCampaign\TempleNotificationCampaignService;
use Illuminate\Console\Command;

/**
 * Class ProcessNotificationCampaignsCommand
 *
 * Artisan command for processing immediate, scheduled, and recurring temple notification campaigns.
 */
class ProcessNotificationCampaignsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'temple:process-notification-campaigns';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process immediate, scheduled, and recurring temple notification campaigns';

    /**
     * Execute the console command.
     */
    public function handle(TempleNotificationCampaignService $service): int
    {
        $this->info('Scanning for ready notification campaigns...');

        $result = $service->dispatchDueCampaigns();

        $this->info("Completed campaign dispatch process. Processed: {$result['processed']} campaign(s), Logs generated: {$result['logs_created']}.");

        return self::SUCCESS;
    }
}
