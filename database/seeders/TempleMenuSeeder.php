<?php

namespace Database\Seeders;

use App\Models\TempleMenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempleMenuSeeder extends Seeder
{
    protected TempleMenu $menuModel;

    public function __construct()
    {
        $this->menuModel = new TempleMenu;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::withoutForeignKeyConstraints(function (): void {
            DB::table('temple_menus')->truncate();
        });

        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? $adminUser->id : 1;
        $now = now();

        // Helper to encode multilingual title JSON
        $titleJson = function ($title) {
            return json_encode(['vi' => $title], JSON_UNESCAPED_UNICODE);
        };

        // 1. Dashboard (Root)
        $dashboardId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tổng quan'),
            'slug' => 'dashboard',
            'link' => 'admin.dashboard.index',
            'icon' => 'bi bi-speedometer2',
            'parent_id' => null,
            'display_order' => 1,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Content Management (Root)
        $contentId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quản lý nội dung'),
            'slug' => 'content-management',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-file-earmark-text',
            'parent_id' => null,
            'display_order' => 2,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.1 General Info (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Giới thiệu chung'),
            'slug' => 'general-info',
            'link' => 'admin.temple-info.index',
            'icon' => 'bi bi-info-circle',
            'parent_id' => $contentId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.2 Rules (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Nội quy hoạt động'),
            'slug' => 'rules',
            'link' => 'admin.rules.index',
            'icon' => 'bi bi-clipboard-check',
            'parent_id' => $contentId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.3 Abbot Biography (Child)
        $biographyId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tiểu sử trụ trì'),
            'slug' => 'abbot-biography',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-person-badge',
            'parent_id' => $contentId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.3.1 Biography List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách tiểu sử'),
            'slug' => 'biography-list',
            'link' => 'admin.temple-abbot.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $biographyId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.3.2 Create Biography (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo tiểu sử mới'),
            'slug' => 'biography-create',
            'link' => 'admin.temple-abbot.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $biographyId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.4 Scriptures (Child)
        $scriptureId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Kinh sách'),
            'slug' => 'scriptures',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-book',
            'parent_id' => $contentId,
            'display_order' => 4,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.4.1 Scripture Categories (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục kinh sách'),
            'slug' => 'scripture-category-list',
            'link' => 'admin.temple-scripture-category.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $scriptureId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.4.2 Create Scripture Category (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục kinh sách'),
            'slug' => 'scripture-category-create',
            'link' => 'admin.temple-scripture-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $scriptureId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.4.3 Scriptures List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách kinh sách'),
            'slug' => 'scripture-list',
            'link' => 'admin.temple-scripture.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $scriptureId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2.4.4 Create Scripture (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thêm kinh sách mới'),
            'slug' => 'scripture-create',
            'link' => 'admin.temple-scripture.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $scriptureId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Đạo sự (Root)
        $spiritualId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Đạo sự'),
            'slug' => 'spiritual-affairs',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-calendar4-event',
            'parent_id' => null,
            'display_order' => 5,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.1 Sự kiện và Lễ hội (Child)
        $eventsId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Sự kiện và Lễ hội'),
            'slug' => 'events-festivals',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-calendar-event',
            'parent_id' => $spiritualId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.1.1 Event Categories (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục sự kiện'),
            'slug' => 'event-category-list',
            'link' => 'admin.temple-event-category.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $eventsId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.1.2 Create Event Category (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục sự kiện'),
            'slug' => 'event-category-create',
            'link' => 'admin.temple-event-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $eventsId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.1.3 Events List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách sự kiện'),
            'slug' => 'event-list',
            'link' => 'admin.temple-event.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $eventsId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.1.4 Create Event (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo sự kiện mới'),
            'slug' => 'event-create',
            'link' => 'admin.temple-event.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $eventsId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.2 Retreats (Child)
        $retreatsId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Khóa tu'),
            'slug' => 'retreats',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-mortarboard',
            'parent_id' => $spiritualId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.2.1 Retreat Categories (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục khóa tu'),
            'slug' => 'retreat-categories-list',
            'link' => 'admin.retreat-category.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $retreatsId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục khóa tu'),
            'slug' => 'retreat-categories-create',
            'link' => 'admin.retreat-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $retreatsId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.2.2 Retreats List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách khóa tu'),
            'slug' => 'retreat-list',
            'link' => 'admin.retreat.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $retreatsId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo khóa tu'),
            'slug' => 'retreat-create',
            'link' => 'admin.retreat.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $retreatsId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.3 Dharma voice (Child)
        $dharmaVoiceId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Pháp âm'),
            'slug' => 'dharma-voice',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-journal-richtext',
            'parent_id' => $spiritualId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.3 Dharma voice (Child)
        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục pháp âm'),
            'slug' => 'dharma-voice-categories',
            'link' => 'admin.dharma-voice-category.list',
            'icon' => 'bi bi-folder',
            'parent_id' => $dharmaVoiceId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.3 Dharma voice (Child)
        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục pháp âm'),
            'slug' => 'dharma-voice-category-create',
            'link' => 'admin.dharma-voice-category.create',
            'icon' => 'bi bi-folder-plus',
            'parent_id' => $dharmaVoiceId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.3 Dharma voice (Child)
        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách pháp âm'),
            'slug' => 'dharma-voice-create',
            'link' => 'admin.dharma-voice.create',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $dharmaVoiceId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3.3 Dharma voice (Child)
        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo pháp âm'),
            'slug' => 'dharma-voice-create',
            'link' => 'admin.dharma-voice.create',
            'icon' => 'bi bi-folder-plus',
            'parent_id' => $dharmaVoiceId,
            'display_order' => 4,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4. Hoạt động (Root)
        $activitiesId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Hoạt động'),
            'slug' => 'activities',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-heart',
            'parent_id' => null,
            'display_order' => 4,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1 Thiện nguyện và Cúng dường (Child)
        $charityId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thiện nguyện và Cúng dường'),
            'slug' => 'charity-donations',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-heart',
            'parent_id' => $activitiesId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1.1 Donation Funds (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quỹ thiện nguyện'),
            'slug' => 'donation-funds',
            'link' => 'admin.donation-fund.index',
            'icon' => 'bi bi-cash',
            'parent_id' => $charityId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1.2 Donation Funds Create (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo quỹ thiện nguyện'),
            'slug' => 'donation-funds-create',
            'link' => 'admin.donation-fund.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $charityId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1.3 Donations List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách công đức'),
            'slug' => 'donation-list',
            'link' => 'admin.donation.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $charityId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1.4 Donations List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Ghi nhận công đức'),
            'slug' => 'donation-create',
            'link' => 'admin.donation.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $charityId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách hoạt động thiện nguyện'),
            'slug' => 'charity-activity-list',
            'link' => 'admin.charity-activity.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $charityId,
            'display_order' => 5,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4.1.5  (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo hoạt động thiện nguyện'),
            'slug' => 'charity-activity-create',
            'link' => 'admin.charity-activity.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $charityId,
            'display_order' => 6,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5. Truyền thông (Root)
        $mediaId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Truyền thông'),
            'slug' => 'media',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-newspaper',
            'parent_id' => null,
            'display_order' => 6,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.1 News (Child)
        $newsId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tin tức'),
            'slug' => 'news',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-newspaper',
            'parent_id' => $mediaId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.1.1 News Categories (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục tin tức'),
            'slug' => 'news-categories',
            'link' => 'admin.temple-news-category.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $newsId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục tin tức'),
            'slug' => 'news-categories-create',
            'link' => 'admin.temple-news-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $newsId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.1.2 News List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách tin tức'),
            'slug' => 'news-list',
            'link' => 'admin.temple-news.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $newsId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo tin tức'),
            'slug' => 'news-create',
            'link' => 'admin.temple-news.create',
            'icon' => 'bi bi-folder-plus',
            'parent_id' => $newsId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.2 Media Library (Child)
        $mediaLibId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thư viện Media'),
            'slug' => 'media-library',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-images',
            'parent_id' => $mediaId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.2.1 Media Folders (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thư mục Media'),
            'slug' => 'media-folders',
            'link' => 'admin.media-folder.list',
            'icon' => 'bi bi-folder',
            'parent_id' => $mediaLibId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thư mục Media'),
            'slug' => 'media-folders-create',
            'link' => 'admin.media-folder.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $mediaLibId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.2.2 Media List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách ảnh thư viện'),
            'slug' => 'media-list',
            'link' => 'admin.temple-media.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $mediaLibId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo ảnh theo thư mục media'),
            'slug' => 'media-create',
            'link' => 'admin.temple-media.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $mediaLibId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.2 Media Library (Child)
        $buddhismPostsCategoryId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Bài vết Phật giáo'),
            'slug' => 'buddhism-post',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-peace',
            'parent_id' => $mediaId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách danh mục bài vết'),
            'slug' => 'buddhism-post-category-list',
            'link' => 'admin.buddhism-post-category.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $buddhismPostsCategoryId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục bài vết'),
            'slug' => 'buddhism-post-category-create',
            'link' => 'admin.buddhism-post-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $buddhismPostsCategoryId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách bài vết'),
            'slug' => 'buddhism-posts-list',
            'link' => 'admin.buddhism-post.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $buddhismPostsCategoryId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo bài vết'),
            'slug' => 'buddhism-posts-create',
            'link' => 'admin.buddhism-post.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $buddhismPostsCategoryId,
            'display_order' => 4,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.3 Notifications (Child)
        $notiId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thông báo'),
            'slug' => 'notifications',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-bell',
            'parent_id' => null,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.3.1 Notification Categories (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh mục thông báo'),
            'slug' => 'notification-categories-list',
            'link' => 'admin.temple-notification-category.index',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $notiId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo danh mục thông báo'),
            'slug' => 'notification-categories-create',
            'link' => 'admin.temple-notification-category.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $notiId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.3.2 Notification Campaigns (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách thông báo'),
            'slug' => 'notification-campaigns',
            'link' => 'admin.temple-notification-campaign.index',
            'icon' => 'bi bi-send',
            'parent_id' => $notiId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 5.3.4 Notification Campaigns (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Tạo thông báo'),
            'slug' => 'notification-campaigns-create',
            'link' => 'admin.temple-notification-campaign.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $notiId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6. Hệ thống (Root)
        $systemId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Hệ thống'),
            'slug' => 'system',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-gear-wide-connected',
            'parent_id' => null,
            'display_order' => 7,
            'depth' => 0,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1 Accounts Management (Child)
        $accId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quản lý tài khoản'),
            'slug' => 'accounts-management',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-people',
            'parent_id' => $systemId,
            'display_order' => 1,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.1 Accounts List (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Danh sách tài khoản'),
            'slug' => 'accounts-list',
            'link' => 'admin.user.list',
            'icon' => 'bi bi-list-columns-reverse',
            'parent_id' => $accId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.2 Add Account (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Thêm tài khoản'),
            'slug' => 'account-create',
            'link' => 'admin.user.create',
            'icon' => 'bi bi-plus-lg',
            'parent_id' => $accId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.3 Roles & Permissions (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quyền và Vai trò'),
            'slug' => 'roles-permissions',
            'link' => 'admin.user.gant',
            'icon' => 'bi bi-shield-check',
            'parent_id' => $accId,
            'display_order' => 3,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.4 Buddhist (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quản lý phật tử'),
            'slug' => 'management-buddhist',
            'link' => 'admin.buddhist.index',
            'icon' => 'bi bi-person-circle',
            'parent_id' => $accId,
            'display_order' => 4,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.5 Monastic (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quản lý tăng/ni'),
            'slug' => 'management-monastic',
            'link' => 'admin.monastic.index',
            'icon' => 'bi bi-person-bounding-box',
            'parent_id' => $accId,
            'display_order' => 5,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.1.6 Email Subscriber (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Quản lý email đăng ký nhận tin'),
            'slug' => 'management-email-subscriber',
            'link' => 'admin.email-subscriber.index',
            'icon' => 'bi bi-envelope-at',
            'parent_id' => $accId,
            'display_order' => 6,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.2 Audit Logs (Child)
        $auditId = DB::table('temple_menus')->insertGetId([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Giám sát hệ thống'),
            'slug' => 'system-monitoring',
            'link' => 'javascript:void(0);',
            'icon' => 'bi bi-shield-lock',
            'parent_id' => $systemId,
            'display_order' => 2,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.2.1 Activity Logs (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Giám sát dữ liệu'),
            'slug' => 'activity-logs',
            'link' => 'admin.activity-log.index',
            'icon' => 'bi bi-database',
            'parent_id' => $auditId,
            'display_order' => 1,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.2.2 Security Logs (Grandchild)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Giám sát người dùng'),
            'slug' => 'security-logs',
            'link' => 'admin.security-log.list',
            'icon' => 'bi bi-shield-exclamation',
            'parent_id' => $auditId,
            'display_order' => 2,
            'depth' => 2,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.4 General Settings (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Cài đặt chung'),
            'slug' => 'general-settings',
            'link' => 'admin.setting.index',
            'icon' => 'bi bi-sliders',
            'parent_id' => $systemId,
            'display_order' => 3,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.4 Privacy Policy and Terms (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Bảo mật & Quyền riêng tư'),
            'slug' => 'privacy-policy-and-terms',
            'link' => 'admin.policy-term.index',
            'icon' => 'bi bi-shield-check',
            'parent_id' => $systemId,
            'display_order' => 4,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.5 General Settings (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Template xuất dữ liệu'),
            'slug' => 'template-export-settings',
            'link' => 'admin.template-export.list',
            'icon' => 'bi bi-filetype-html',
            'parent_id' => $systemId,
            'display_order' => 5,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 6.6 Menu Configuration (Child)
        DB::table('temple_menus')->insert([
            'code' => generate_external_code($this->menuModel),
            'title' => $titleJson('Cấu hình menu'),
            'slug' => 'menu-config',
            'link' => 'admin.temple-menu.list',
            'icon' => 'bi bi-menu-button-wide',
            'parent_id' => $systemId,
            'display_order' => 6,
            'depth' => 1,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => 1,
            'is_system' => 1,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->command->info('Temple menus reseeded successfully to match navbar structure 100%!');
    }
}
