<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailDigestService;
use Illuminate\Console\Command;

class SendSubscriberDigestsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'temple:send-subscriber-digests {--frequency= : Filter by frequency (daily, weekly, monthly)} {--force : Ignore last_sent_at window and send to all active subscribers}';

    /**
     * @var string
     */
    protected $description = 'Send scheduled HTML digest emails to active email subscribers';

    public function handle(EmailDigestService $digestService): int
    {
        $frequency = $this->option('frequency');
        $force = (bool) $this->option('force');

        $this->info('Dispatching scheduled subscriber digest emails...');

        $result = $digestService->dispatchDueDigests(
            frequency: is_string($frequency) && $frequency !== '' ? $frequency : null,
            force: $force,
        );

        $this->info("Completed. Processed: {$result['processed']}, Sent: {$result['sent']}, Failed: {$result['failed']}, Skipped: {$result['skipped']}.");

        return self::SUCCESS;
    }
}
