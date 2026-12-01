<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * List of all system resources mapped from your database tables.
     * Key: Resource identifier for the permission.
     * Value: English display name for administration description.
     */
    private array $tables = [
        // --- CORE SYSTEM & USER MANAGEMENT ---
        'users' => 'User Account',
        'role' => 'Role & Permission',
        'buddhists' => 'Buddhist Member',
        'comments' => 'Comment Management',
        'settings' => 'System Setting',
        'content_settings' => 'Content Configuration',
        'email_subscribers' => 'Email Subscriber',
        'activity_logs' => 'Activity Log',
        'security_logs' => 'Security Log',

        // --- TEMPLE INFORMATION & HISTORY ---
        'temple_info' => 'General Temple Info',
        'temple_abbots' => 'Abbot & Monks Biography',
        'temple_history_timelines' => 'Historical Timeline',
        'temple_achievements' => 'Achievement & Contribution',
        'temple_heroes' => 'Historical Figure',
        'temple_rules' => 'Temple Rule & Regulation',
        'temple_menus' => 'Navigation Menu Config',

        // --- NEWS, ARTICLES & EVENTS ---
        'temple_news' => 'News Article',
        'temple_news_categories' => 'News Category',
        'temple_events' => 'Event & Ceremony',
        'temple_event_categories' => 'Event Category',
        'temple_tags' => 'Metadata Tag',

        // --- GALLERY & MULTIMEDIA ---
        'temple_galleries' => 'Photo Gallery',
        'temple_gallery_categories' => 'Gallery Category',
        'temple_media' => 'Media Asset Storage',
        'temple_media_folders' => 'Media Directory',

        // --- RETREATS & SCRIPTURES ---
        'retreats' => 'Monastic Retreat Course',
        'retreat_categories' => 'Retreat Category',
        'temple_scriptures' => 'Buddhist Scripture & Dharma',
        'temple_scripture_categories' => 'Scripture Category',
        'temple_dharma_voices' => 'Dharma Voice Discourse',
        'temple_dharma_voice_categories' => 'Dharma Voice Category',

        // --- NOTIFICATIONS & CAMPAIGNS ---
        'temple_notification_campaigns' => 'Notification Campaign',
        'temple_notification_categories' => 'Notification Category',
        'temple_notification_templates' => 'Notification Template',
        'temple_notification_logs' => 'Notification Delivery Log',

        // --- SYSTEM & INFRASTRUCTURE ---
        'password_reset_tokens' => 'Password Reset Token',
        'personal_access_tokens' => 'Personal Access Token',
        'user_sessions' => 'User Session',
        'cache' => 'Cache Storage',
        'cache_locks' => 'Cache Lock',
        'jobs' => 'Queue Job',
        'job_batches' => 'Job Batch',
        'failed_jobs' => 'Failed Job',
    ];

    /**
     * Core CRUD actions for each system resource
     */
    private array $actions = [
        'create' => 'Create',
        'read' => 'Read',
        'update' => 'Update',
        'delete' => 'Delete',
    ];

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        // 1. Disable foreign key checks to safely truncate the existing data
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        DB::table('permissions')->truncate();
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // 2. Resolve the actor user ID (defaults to the first user found in the DB)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $permissions = [];
        $now = now();

        // 3. Loop through resources and actions to compile the final dataset
        foreach ($this->tables as $resource => $displayName) {
            foreach ($this->actions as $action => $actionName) {
                $permissionName = "{$resource}:{$action}";

                $permissions[] = [
                    'code' => $permissionName, // Assigned to satisfy the required 'code' column
                    'permission_name' => $permissionName,
                    'description' => "Allows user to {$actionName} data within the {$displayName} module",
                    'resource' => $resource,
                    'action' => $action,
                    'is_active' => 1,
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // 4. Batch processing: chunk the dataset into sets of 50 to optimize database insert execution
        foreach (array_chunk($permissions, 50) as $chunk) {
            DB::table('permissions')->insert($chunk);
        }

        // 5. Output operation metrics to the terminal command line
        $totalCreated = count($permissions);
        $this->command->info('--------------------------------------------------');
        $this->command->info(' [SUCCESS] Database permissions reseeded successfully!');
        $this->command->line(' Total Resources (Modules) registered: '.count($this->tables));
        $this->command->line(" Total Permissions compiled (4 actions each): {$totalCreated}");
        $this->command->info('--------------------------------------------------');
    }
}
