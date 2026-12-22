<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PermissionSeeder extends Seeder
{
    /**
     * List of all system resources mapped from your database tables.
     * Key: Resource identifier for the permission.
     * Value: English display name for administration description.
     */
    private array $tables = [
        // --- CORE SYSTEM & RBAC ---
        'models' => 'Model Registry',
        'users' => 'User Account',
        'roles' => 'Role Management',
        'permissions' => 'Permission Management',
        'role_users' => 'User Role Assignment',
        'permission_roles' => 'Role Permission Assignment',
        'role_menu_permissions' => 'Role Menu Permission',
        'permission_models' => 'Model Permission Assignment',
        'settings' => 'System Setting',
        'pages' => 'Static Page',
        'content_settings' => 'Content Configuration',
        'export_templates' => 'Export Template',
        'email_subscribers' => 'Email Subscriber',
        'activity_logs' => 'Activity Log',
        'security_logs' => 'Security Log',
        'daily_visit_stats' => 'Daily Visit Statistic',

        // --- TEMPLE CORE, MONASTICS & BUDDHISTS ---
        'buddhists' => 'Buddhist Member',
        'monastics' => 'Monastic Directory',
        'temple_info' => 'General Temple Info',
        'temple_abbots' => 'Abbot & Monks Biography',
        'temple_history_timelines' => 'Historical Timeline',
        'temple_achievements' => 'Achievement & Contribution',
        'temple_heroes' => 'Historical Figure',
        'temple_rules' => 'Temple Rule & Regulation',
        'temple_menus' => 'Navigation Menu Config',
        'temple_refuge_registrations' => 'Refuge Registration',
        'temple_refuge_periods' => 'Refuge Period',
        'temple_buddhist_groups' => 'Buddhist Group',
        'temple_buddhist_group_members' => 'Buddhist Group Member',
        'memorial_tablets' => 'Memorial Tablet',
        'prayer_requests' => 'Prayer Request',

        // --- VOLUNTEERS ---
        'volunteer_teams' => 'Volunteer Team',
        'volunteer_team_members' => 'Volunteer Team Member',
        'volunteer_assignments' => 'Volunteer Assignment',

        // --- NEWS, ARTICLES, EVENTS & INTERACTIONS ---
        'temple_news' => 'News Article',
        'temple_news_categories' => 'News Category',
        'temple_events' => 'Event & Ceremony',
        'temple_event_categories' => 'Event Category',
        'event_registrations' => 'Event Registration',
        'temple_web_announcements' => 'Web Announcement',
        'buddhism_post_categories' => 'Buddhism Post Category',
        'buddhism_posts' => 'Buddhism Post',
        'temple_tags' => 'Metadata Tag',
        'taggables' => 'Content Tag Assignment',
        'comments' => 'Comment Management',
        'likes' => 'Like Reaction',
        'bookmarks' => 'Bookmark Collection',
        'content_revisions' => 'Content Revision',
        'faqs' => 'FAQ Management',

        // --- GALLERY & MULTIMEDIA ---
        'temple_galleries' => 'Photo Gallery',
        'temple_gallery_items' => 'Photo Gallery Item',
        'temple_gallery_categories' => 'Gallery Category',
        'temple_media' => 'Media Asset Storage',
        'media_folders' => 'Media Directory',
        'temple_media_folders' => 'Legacy Media Directory',
        'model_has_media' => 'Model Media Attachment',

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

        // --- CHARITY & DONATIONS ---
        'donation_funds' => 'Donation Fund',
        'donation_periods' => 'Donation Period',
        'charity_activities' => 'Charity Activity',
        'donations' => 'Donation Record',
        'temple_disbursements' => 'Temple Disbursement',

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
        Schema::withoutForeignKeyConstraints(function (): void {
            DB::table('permissions')->truncate();
        });

        // Resolve the actor user ID (defaults to the first user found in the DB)
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;

        $permissions = [];
        $now = now();

        // Loop through resources and actions to compile the final dataset
        foreach ($this->tables as $resource => $displayName) {
            foreach ($this->actions as $action => $actionName) {
                $permissionName = "{$resource}.{$action}";

                $permissions[] = [
                    'permission_name' => $permissionName,
                    'description' => "Allows user to {$actionName} data within the {$displayName} module",
                    'resource' => $resource,
                    'action' => $action,
                    'is_active' => true,
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Batch processing: chunk the dataset into sets of 50 to optimize database insert execution
        foreach (array_chunk($permissions, 50) as $chunk) {
            DB::table('permissions')->insert($chunk);
        }

        $totalCreated = count($permissions);
        $this->command?->info('--------------------------------------------------');
        $this->command?->info(' [SUCCESS] Database permissions reseeded successfully!');
        $this->command?->line(' Total Resources (Modules) registered: '.count($this->tables));
        $this->command?->line(" Total Permissions compiled (4 actions each): {$totalCreated}");
        $this->command?->info('--------------------------------------------------');
    }
}
