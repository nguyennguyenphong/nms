<?php

namespace App\Console\Commands;

use App\Modules\Admin\Application\Services\Permission\PermissionGenerator;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'system:sync-permissions';

    protected $description = 'Sync system permissions';

    public function handle(PermissionGenerator $generator)
    {
        $count = $generator->generate();

        $this->info("Permissions synced: {$count}");
    }
}
