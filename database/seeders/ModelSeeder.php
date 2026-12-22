<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModelSeeder extends Seeder
{
    /**
     * Complete list of application tables and corresponding model names to seed.
     * Key: Exact database table name.
     * Value: StudlyCase model name used to generate the PSR-4 path.
     */
    private array $models = [
        // --- RBAC & SYSTEM CORE ---
        'models' => 'Model',
        'role' => 'Role',
        'permissions' => 'Permission',
        'permission_role' => 'PermissionRole',
        'role_menu_permissions' => 'RoleMenuPermission',
        'permission_models' => 'PermissionModel',
        'users' => 'User',
        'role_user' => 'RoleUser',
        'password_reset_tokens' => 'PasswordResetToken',
        'personal_access_tokens' => 'PersonalAccessToken',
        'user_sessions' => 'UserSession',
        'settings' => 'Setting',
        'pages' => 'Page',
        'content_settings' => 'ContentSetting',
        'export_templates' => 'ExportTemplate',
        'activity_logs' => 'ActivityLog',
        'security_logs' => 'SecurityLog',
        'email_subscribers' => 'EmailSubscriber',
        'daily_visit_stats' => 'DailyVisitStat',

        // --- TEMPLE CORE, MONASTICS & BUDDHISTS ---
        'buddhists' => 'Buddhist',
        'monastics' => 'Monastic',
        'temple_info' => 'TempleInfo',
        'temple_abbots' => 'TempleAbbot',
        'temple_history_timelines' => 'TempleHistoryTimeline',
        'temple_achievements' => 'TempleAchievement',
        'temple_heroes' => 'TempleHero',
        'temple_rules' => 'TempleRule',
        'temple_menus' => 'TempleMenu',
        'temple_refuge_registrations' => 'TempleRefugeRegistration',
        'temple_refuge_periods' => 'TempleRefugePeriod',
        'temple_buddhist_groups' => 'TempleBuddhistGroup',
        'temple_buddhist_group_members' => 'TempleBuddhistGroupMember',
        'memorial_tablets' => 'MemorialTablet',
        'prayer_requests' => 'PrayerRequest',

        // --- VOLUNTEERS ---
        'volunteer_teams' => 'VolunteerTeam',
        'volunteer_team_members' => 'VolunteerTeamMember',
        'volunteer_assignments' => 'VolunteerAssignment',

        // --- CONTENT, EVENTS, RETREATS & MEDIA ---
        'temple_news_categories' => 'TempleNewsCategory',
        'temple_news' => 'TempleNews',
        'temple_event_categories' => 'TempleEventCategory',
        'temple_events' => 'TempleEvent',
        'event_registrations' => 'EventRegistration',
        'temple_web_announcements' => 'TempleWebAnnouncement',
        'retreat_categories' => 'TempleRetreatCategory',
        'retreats' => 'TempleRetreat',
        'temple_scripture_categories' => 'TempleScriptureCategory',
        'temple_scriptures' => 'TempleScripture',
        'temple_dharma_voice_categories' => 'DharmaVoiceCategory',
        'temple_dharma_voices' => 'DharmaVoice',
        'buddhism_post_categories' => 'BuddhismPostCategory',
        'buddhism_posts' => 'BuddhismPost',
        'temple_tags' => 'TempleTag',
        'taggables' => 'Taggable',
        'comments' => 'Comment',
        'likes' => 'Like',
        'bookmarks' => 'Bookmark',
        'content_revisions' => 'ContentRevision',
        'faqs' => 'Faq',
        'media_folders' => 'TempleMediaFolder',
        'temple_media' => 'TempleMedia',
        'model_has_media' => 'TempleModelHasMedia',
        'temple_gallery_categories' => 'TempleGalleryCategory',
        'temple_galleries' => 'TempleGallery',
        'temple_gallery_items' => 'TempleGalleryItem',

        // --- NOTIFICATIONS ---
        'temple_notification_categories' => 'TempleNotificationCategory',
        'temple_notification_templates' => 'TempleNotificationTemplate',
        'temple_notification_campaigns' => 'TempleNotificationCampaign',
        'temple_notification_logs' => 'TempleNotificationLog',

        // --- CHARITY & DONATIONS ---
        'donation_funds' => 'DonationFund',
        'donation_periods' => 'DonationPeriod',
        'charity_activities' => 'CharityActivity',
        'donations' => 'Donation',
        'temple_disbursements' => 'TempleDisbursement',

        // --- INFRASTRUCTURE (CACHE & QUEUE) ---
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
        Schema::withoutForeignKeyConstraints(function (): void {
            DB::table('models')->truncate();
        });

        // Resolve the actor user ID (falls back to 1 if user table is not seeded yet)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $modelRecords = [];
        $now = now();

        foreach ($this->models as $tableName => $className) {
            $modelRecords[] = [
                'model_name' => "/App/Models/{$className}",
                'table_name' => $tableName,
                'display_name' => $tableName,
                'is_active' => true,
                'created_by' => $adminId,
                'updated_by' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Batch processing: chunk inputs to stay well below SQL parameter limits
        foreach (array_chunk($modelRecords, 50) as $chunk) {
            DB::table('models')->insert($chunk);
        }
    }
}
