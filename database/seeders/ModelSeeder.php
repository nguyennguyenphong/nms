<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModelSeeder extends Seeder
{
    /**
     * Complete list of application core models to seed.
     * Key: The short slug/display name (matches table names logically).
     * Value: The singular/studly name used to generate the full PSR-4 class path.
     */
    private array $models = [
        // --- SYSTEM & USERS ---
        'users' => 'User',
        'role' => 'Role',
        'permissions' => 'Permission',
        'buddhists' => 'Buddhist',
        'comments' => 'Comment',
        'settings' => 'Setting',
        'content_settings' => 'ContentSetting',
        'activity_logs' => 'ActivityLog',
        'security_logs' => 'SecurityLog',
        'email_subscribers' => 'EmailSubscriber',

        // --- TEMPLE CORE & HISTORY ---
        'temple_info' => 'TempleInfo',
        'temple_abbots' => 'TempleAbbot',
        'temple_history_timelines' => 'TempleHistoryTimeline',
        'temple_achievements' => 'TempleAchievement',
        'temple_heroes' => 'TempleHero',
        'temple_rules' => 'TempleRule',
        'temple_menus' => 'TempleMenu',

        // --- CONTENT & MEDIA ---
        'temple_news' => 'TempleNews',
        'temple_news_categories' => 'TempleNewsCategory',
        'temple_events' => 'TempleEvent',
        'temple_event_categories' => 'TempleEventCategory',
        'temple_tags' => 'TempleTag',
        'temple_media' => 'TempleMedia',
        'temple_media_folders' => 'TempleMediaFolder',
        'temple_galleries' => 'TempleGallery',
        'temple_gallery_categories' => 'TempleGalleryCategory',

        // --- COURSES & SCRIPTURES ---
        'retreats' => 'TempleRetreat',
        'retreat_categories' => 'TempleRetreatCategory',
        'temple_scriptures' => 'TempleScripture',
        'temple_scripture_categories' => 'TempleScriptureCategory',
        'temple_dharma_voices' => 'DharmaVoice',
        'temple_dharma_voice_categories' => 'DharmaVoiceCategory',

        // --- NOTIFICATIONS ---
        'temple_notification_campaigns' => 'TempleNotificationCampaign',
        'temple_notification_categories' => 'TempleNotificationCategory',
        'temple_notification_templates' => 'TempleNotificationTemplate',
        'temple_notification_logs' => 'TempleNotificationLog',

        // --- CHARITY & DONATIONS ---
        'donation_funds' => 'DonationFund',
        'donation_periods' => 'DonationPeriod',
        'charity_activities' => 'CharityActivity',
        'donations' => 'Donation',
        'temple_disbursements' => 'TempleDisbursement',

        // --- SYSTEM & INFRASTRUCTURE ---
        'password_reset_tokens' => 'PasswordResetToken',
        'personal_access_tokens' => 'PersonalAccessToken',
        'user_sessions' => 'UserSession',
        'cache' => 'Cache',
        'cache_locks' => 'CacheLock',
        'jobs' => 'Job',
        'job_batches' => 'JobBatch',
        'failed_jobs' => 'FailedJob',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Disable foreign key constraints to clean up the table safely
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        DB::table('models')->truncate();
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // 2. Resolve the actor user ID (falls back to 1 if user table is not seeded yet)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $modelRecords = [];
        $now = now();

        // 3. Compile datasets from the definition array
        foreach ($this->models as $slug => $className) {

            // Format matching your migration comment standard: "/App/Models/Users"
            $fullModelNamespace = "/App/Models/{$className}";

            $modelRecords[] = [
                'code' => $slug,              // Assigned to satisfy the required 'code' column
                'model_name' => $fullModelNamespace, // e.g., "/App/Models/User"
                'table_name' => $slug,              // e.g., "users"
                'display_name' => $slug,              // e.g., "users"
                'is_active' => 1,
                'created_by' => $adminId,
                'updated_by' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // 4. Batch processing: chunk inputs to stay well below SQL parameter limits
        foreach (array_chunk($modelRecords, 50) as $chunk) {
            DB::table('models')->insert($chunk);
        }

        // 5. Console output logging
        $this->command->info('--------------------------------------------------');
        $this->command->info(' [SUCCESS] Database "models" reseeded successfully!');
        $this->command->line(' Total Model classes registered: '.count($modelRecords));
        $this->command->info('--------------------------------------------------');
    }
}
