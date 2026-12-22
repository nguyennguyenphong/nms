<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TempleMenuSeeder extends Seeder
{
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

        $groups = $this->menuTree();

        foreach ($groups as $groupOrder => $group) {
            $groupId = $this->insertMenu($group, null, 0, $groupOrder + 1, $adminId, $now);

            foreach ($group['items'] ?? [] as $itemOrder => $item) {
                $itemId = $this->insertMenu($item, $groupId, 1, $itemOrder + 1, $adminId, $now);

                foreach ($item['children'] ?? [] as $childOrder => $child) {
                    $this->insertMenu($child, $itemId, 2, $childOrder + 1, $adminId, $now);
                }
            }
        }
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function insertMenu(
        array $node,
        ?int $parentId,
        int $depth,
        int $order,
        int $adminId,
        mixed $now,
    ): int {
        return DB::table('temple_menus')->insertGetId([
            'title' => json_encode($node['title'], JSON_UNESCAPED_UNICODE),
            'slug' => $node['slug'],
            'link' => $node['link'] ?? null,
            'icon' => $node['icon'] ?? 'list',
            'parent_id' => $parentId,
            'display_order' => $order,
            'depth' => $depth,
            'guard_name' => 'admin',
            'visibility' => 'auth_only',
            'type' => 'custom',
            'is_active' => true,
            'is_system' => true,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function menuTree(): array
    {
        return [
            [
                'slug' => 'group-workspace',
                'title' => ['vi' => 'Không gian làm việc', 'en' => 'Workspace', 'zh' => '工作区'],
                'icon' => 'dashboard',
                'items' => [
                    [
                        'slug' => 'admin-dashboard',
                        'title' => ['vi' => 'Tổng quan', 'en' => 'Overview', 'zh' => '概览'],
                        'link' => 'admin.dashboard.index',
                        'icon' => 'dashboard',
                    ],
                ],
            ],
            [
                'slug' => 'group-dharma-education',
                'title' => ['vi' => 'Pháp vụ & Giáo dục', 'en' => 'Dharma & Education', 'zh' => '法务与教育'],
                'icon' => 'book',
                'items' => [
                    [
                        'slug' => 'events-group',
                        'title' => ['vi' => 'Sự kiện', 'en' => 'Events', 'zh' => '活动'],
                        'icon' => 'calendar',
                        'children' => [
                            ['slug' => 'events-list', 'title' => ['vi' => 'Danh sách sự kiện', 'en' => 'Events List', 'zh' => '活动列表'], 'link' => 'admin.temple-event.index', 'icon' => 'list'],
                            ['slug' => 'events-create', 'title' => ['vi' => 'Thêm sự kiện', 'en' => 'Create Event', 'zh' => '创建活动'], 'link' => 'admin.temple-event.create', 'icon' => 'plus'],
                            ['slug' => 'event-categories', 'title' => ['vi' => 'Danh mục sự kiện', 'en' => 'Event Categories', 'zh' => '活动分类'], 'link' => 'admin.temple-event-category.index', 'icon' => 'folder'],
                        ],
                    ],
                    [
                        'slug' => 'retreats-group',
                        'title' => ['vi' => 'Khóa tu & Nghi lễ', 'en' => 'Retreats & Rituals', 'zh' => '禅修与法会'],
                        'icon' => 'retreat',
                        'children' => [
                            ['slug' => 'retreats-list', 'title' => ['vi' => 'Danh sách khóa tu', 'en' => 'Retreats List', 'zh' => '禅修列表'], 'link' => 'admin.retreat.index', 'icon' => 'list'],
                            ['slug' => 'retreats-create', 'title' => ['vi' => 'Thêm khóa tu', 'en' => 'Create Retreat', 'zh' => '创建禅修'], 'link' => 'admin.retreat.create', 'icon' => 'plus'],
                            ['slug' => 'retreat-categories', 'title' => ['vi' => 'Danh mục khóa tu', 'en' => 'Retreat Categories', 'zh' => '禅修分类'], 'link' => 'admin.retreat-category.index', 'icon' => 'folder'],
                        ],
                    ],
                    [
                        'slug' => 'dharma-voices-group',
                        'title' => ['vi' => 'Pháp âm', 'en' => 'Dharma Voices', 'zh' => '法音'],
                        'icon' => 'volume',
                        'children' => [
                            ['slug' => 'dharma-voices-list', 'title' => ['vi' => 'Danh sách pháp âm', 'en' => 'Dharma Voices List', 'zh' => '法音列表'], 'link' => 'admin.dharma-voice.index', 'icon' => 'list'],
                            ['slug' => 'dharma-voices-create', 'title' => ['vi' => 'Thêm pháp âm', 'en' => 'Create Dharma Voice', 'zh' => '新增法音'], 'link' => 'admin.dharma-voice.create', 'icon' => 'plus'],
                            ['slug' => 'dharma-voice-categories', 'title' => ['vi' => 'Danh mục pháp âm', 'en' => 'Dharma Voice Categories', 'zh' => '法音分类'], 'link' => 'admin.dharma-voice-category.index', 'icon' => 'folder'],
                        ],
                    ],
                    [
                        'slug' => 'scriptures-group',
                        'title' => ['vi' => 'Kinh điển', 'en' => 'Scriptures', 'zh' => '经典'],
                        'icon' => 'book',
                        'children' => [
                            ['slug' => 'scriptures-list', 'title' => ['vi' => 'Danh sách kinh điển', 'en' => 'Scriptures List', 'zh' => '经典列表'], 'link' => 'admin.temple-scripture.index', 'icon' => 'list'],
                            ['slug' => 'scriptures-create', 'title' => ['vi' => 'Thêm kinh điển', 'en' => 'Create Scripture', 'zh' => '新增经典'], 'link' => 'admin.temple-scripture.create', 'icon' => 'plus'],
                            ['slug' => 'scripture-categories', 'title' => ['vi' => 'Danh mục kinh điển', 'en' => 'Scripture Categories', 'zh' => '经典分类'], 'link' => 'admin.temple-scripture-category.index', 'icon' => 'folder'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'group-merit-charity',
                'title' => ['vi' => 'Công đức & Từ thiện', 'en' => 'Merit & Charity', 'zh' => '功德与慈善'],
                'icon' => 'heart',
                'items' => [
                    [
                        'slug' => 'donations-group',
                        'title' => ['vi' => 'Công đức', 'en' => 'Donations', 'zh' => '功德捐赠'],
                        'icon' => 'heart',
                        'children' => [
                            ['slug' => 'donations-list', 'title' => ['vi' => 'Danh sách công đức', 'en' => 'Donations List', 'zh' => '功德列表'], 'link' => 'admin.donation.index', 'icon' => 'list'],
                            ['slug' => 'donations-create', 'title' => ['vi' => 'Thêm công đức', 'en' => 'Create Donation', 'zh' => '新增功德'], 'link' => 'admin.donation.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'donation-funds-group',
                        'title' => ['vi' => 'Quỹ công đức', 'en' => 'Donation Funds', 'zh' => '功德基金'],
                        'icon' => 'cash',
                        'children' => [
                            ['slug' => 'donation-funds-list', 'title' => ['vi' => 'Danh sách quỹ', 'en' => 'Funds List', 'zh' => '基金列表'], 'link' => 'admin.donation-fund.index', 'icon' => 'folder'],
                            ['slug' => 'donation-funds-create', 'title' => ['vi' => 'Thêm quỹ công đức', 'en' => 'Create Fund', 'zh' => '新增基金'], 'link' => 'admin.donation-fund.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'charity-activities-group',
                        'title' => ['vi' => 'Hoạt động từ thiện', 'en' => 'Charity Activities', 'zh' => '慈善活动'],
                        'icon' => 'sparkles',
                        'children' => [
                            ['slug' => 'charity-activities-list', 'title' => ['vi' => 'Danh sách hoạt động', 'en' => 'Activities List', 'zh' => '活动列表'], 'link' => 'admin.charity-activity.index', 'icon' => 'list'],
                            ['slug' => 'charity-activities-create', 'title' => ['vi' => 'Thêm hoạt động', 'en' => 'Create Activity', 'zh' => '新增活动'], 'link' => 'admin.charity-activity.create', 'icon' => 'plus'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'group-media-news',
                'title' => ['vi' => 'Truyền thông & Tin tức', 'en' => 'Media & News', 'zh' => '媒体与新闻'],
                'icon' => 'news',
                'items' => [
                    [
                        'slug' => 'news-group',
                        'title' => ['vi' => 'Tin tức & Nội dung', 'en' => 'News & Content', 'zh' => '新闻与内容'],
                        'icon' => 'news',
                        'children' => [
                            ['slug' => 'news-list', 'title' => ['vi' => 'Danh sách tin tức', 'en' => 'News List', 'zh' => '新闻列表'], 'link' => 'admin.temple-news.index', 'icon' => 'list'],
                            ['slug' => 'news-create', 'title' => ['vi' => 'Thêm tin tức', 'en' => 'Create News', 'zh' => '发布新闻'], 'link' => 'admin.temple-news.create', 'icon' => 'plus'],
                            ['slug' => 'news-categories', 'title' => ['vi' => 'Danh mục tin tức', 'en' => 'News Categories', 'zh' => '新闻分类'], 'link' => 'admin.temple-news-category.index', 'icon' => 'folder'],
                            ['slug' => 'temple-tags', 'title' => ['vi' => 'Thẻ nội dung (Tags)', 'en' => 'Content Tags', 'zh' => '内容标签'], 'link' => 'admin.temple-tags.index', 'icon' => 'tag'],
                            ['slug' => 'comments', 'title' => ['vi' => 'Bình luận', 'en' => 'Comments', 'zh' => '评论管理'], 'link' => 'admin.comments.index', 'icon' => 'messageDots'],
                        ],
                    ],
                    ['slug' => 'web-announcements', 'title' => ['vi' => 'Thông báo Website', 'en' => 'Web Announcements', 'zh' => '网站公告'], 'link' => 'admin.temple-web-announcements.index', 'icon' => 'announcement'],
                    ['slug' => 'temple-heroes', 'title' => ['vi' => 'Banner Hero', 'en' => 'Hero Banners', 'zh' => '横幅管理'], 'link' => 'admin.temple-heroes.index', 'icon' => 'layout'],
                    ['slug' => 'faqs', 'title' => ['vi' => 'Câu hỏi thường gặp (FAQ)', 'en' => 'FAQs', 'zh' => '常见问题'], 'link' => 'admin.faqs.index', 'icon' => 'help'],
                    [
                        'slug' => 'gallery-group',
                        'title' => ['vi' => 'Thư viện ảnh', 'en' => 'Media Gallery', 'zh' => '图库媒体'],
                        'icon' => 'media',
                        'children' => [
                            ['slug' => 'gallery-categories', 'title' => ['vi' => 'Danh mục thư viện', 'en' => 'Gallery Categories', 'zh' => '图库分类'], 'link' => 'admin.temple-gallery-category.index', 'icon' => 'folder'],
                            ['slug' => 'gallery-list', 'title' => ['vi' => 'Danh sách hình ảnh', 'en' => 'Gallery List', 'zh' => '图片列表'], 'link' => 'admin.temple-gallery.index', 'icon' => 'photo'],
                            ['slug' => 'gallery-create', 'title' => ['vi' => 'Thêm hình ảnh', 'en' => 'Add Gallery', 'zh' => '添加图片'], 'link' => 'admin.temple-gallery.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'notifications-group',
                        'title' => ['vi' => 'Thông báo & Chiến dịch', 'en' => 'Notifications', 'zh' => '通知中心'],
                        'icon' => 'bell',
                        'children' => [
                            ['slug' => 'notifications-list', 'title' => ['vi' => 'Chiến dịch thông báo', 'en' => 'Campaigns', 'zh' => '通知活动'], 'link' => 'admin.temple-notification-campaign.index', 'icon' => 'list'],
                            ['slug' => 'notifications-create', 'title' => ['vi' => 'Tạo chiến dịch', 'en' => 'Create Campaign', 'zh' => '创建通知'], 'link' => 'admin.temple-notification-campaign.create', 'icon' => 'plus'],
                            ['slug' => 'notifications-categories', 'title' => ['vi' => 'Danh mục thông báo', 'en' => 'Notification Categories', 'zh' => '通知分类'], 'link' => 'admin.temple-notification-category.index', 'icon' => 'folder'],
                            ['slug' => 'notifications-templates', 'title' => ['vi' => 'Mẫu thông báo', 'en' => 'Notification Templates', 'zh' => '通知模板'], 'link' => 'admin.temple-notification-template.index', 'icon' => 'file'],
                            ['slug' => 'notifications-logs', 'title' => ['vi' => 'Nhật ký gửi', 'en' => 'Notification Logs', 'zh' => '发送日志'], 'link' => 'admin.temple-notification-log.index', 'icon' => 'history'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'group-temple-community',
                'title' => ['vi' => 'Chùa & Cộng đồng', 'en' => 'Temple & Community', 'zh' => '寺院与社区'],
                'icon' => 'building',
                'items' => [
                    ['slug' => 'temple-info', 'title' => ['vi' => 'Thông tin chùa', 'en' => 'Temple Information', 'zh' => '寺院信息'], 'link' => 'admin.temple-info.index', 'icon' => 'building'],
                    ['slug' => 'temple-achievements', 'title' => ['vi' => 'Thành tựu chùa', 'en' => 'Temple Achievements', 'zh' => '寺院成就'], 'link' => 'admin.temple-achievements.index', 'icon' => 'award'],
                    ['slug' => 'monastics', 'title' => ['vi' => 'Tăng / Ni', 'en' => 'Monastics', 'zh' => '僧尼管理'], 'link' => 'admin.monastic.index', 'icon' => 'userCheck'],
                    [
                        'slug' => 'abbots-group',
                        'title' => ['vi' => 'Trụ trì qua các thời kỳ', 'en' => 'Abbots', 'zh' => '历代住持'],
                        'icon' => 'abbot',
                        'children' => [
                            ['slug' => 'abbots-list', 'title' => ['vi' => 'Danh sách trụ trì', 'en' => 'Abbots List', 'zh' => '住持列表'], 'link' => 'admin.temple-abbot.index', 'icon' => 'list'],
                            ['slug' => 'abbots-create', 'title' => ['vi' => 'Thêm trụ trì', 'en' => 'Add Abbot', 'zh' => '新增住持'], 'link' => 'admin.temple-abbot.create', 'icon' => 'plus'],
                        ],
                    ],
                    ['slug' => 'temple-rules', 'title' => ['vi' => 'Nội quy chùa', 'en' => 'Temple Rules', 'zh' => '寺院规约'], 'link' => 'admin.rules.index', 'icon' => 'check'],
                    ['slug' => 'buddhists', 'title' => ['vi' => 'Phật tử', 'en' => 'Buddhists', 'zh' => '佛弟子'], 'link' => 'admin.buddhist.index', 'icon' => 'users'],
                    ['slug' => 'refuge-periods', 'title' => ['vi' => 'Đợt Quy Y', 'en' => 'Refuge Periods', 'zh' => '皈依期次'], 'link' => 'admin.temple-refuge-periods.index', 'icon' => 'calendar'],
                    ['slug' => 'refuge-registrations', 'title' => ['vi' => 'Đăng ký Quy Y', 'en' => 'Refuge Registrations', 'zh' => '皈依登记'], 'link' => 'admin.temple-refuge-registrations.index', 'icon' => 'certificate'],
                    [
                        'slug' => 'volunteers-group',
                        'title' => ['vi' => 'Tình nguyện viên', 'en' => 'Volunteers', 'zh' => '义工团队'],
                        'icon' => 'usersGroup',
                        'children' => [
                            ['slug' => 'volunteer-teams', 'title' => ['vi' => 'Đội tình nguyện', 'en' => 'Volunteer Teams', 'zh' => '义工团队'], 'link' => 'admin.volunteer-teams.index', 'icon' => 'users'],
                            ['slug' => 'volunteer-team-members', 'title' => ['vi' => 'Thành viên đội', 'en' => 'Team Members', 'zh' => '团队成员'], 'link' => 'admin.volunteer-team-members.index', 'icon' => 'userCheck'],
                            ['slug' => 'volunteer-assignments', 'title' => ['vi' => 'Phân công nhiệm vụ', 'en' => 'Assignments', 'zh' => '任务分配'], 'link' => 'admin.volunteer-assignments.index', 'icon' => 'clipboardList'],
                        ],
                    ],
                    ['slug' => 'email-subscribers', 'title' => ['vi' => 'Email đăng ký nhận tin', 'en' => 'Email Subscribers', 'zh' => '邮件订阅'], 'link' => 'admin.email-subscriber.index', 'icon' => 'mail'],
                ],
            ],
            [
                'slug' => 'group-system-management',
                'title' => ['vi' => 'Quản trị hệ thống', 'en' => 'System Administration', 'zh' => '系统管理'],
                'icon' => 'settings',
                'items' => [
                    [
                        'slug' => 'users-group',
                        'title' => ['vi' => 'Tài khoản quản trị', 'en' => 'Users', 'zh' => '用户管理'],
                        'icon' => 'users',
                        'children' => [
                            ['slug' => 'users-list', 'title' => ['vi' => 'Danh sách tài khoản', 'en' => 'Users List', 'zh' => '用户列表'], 'link' => 'admin.user.index', 'icon' => 'list'],
                            ['slug' => 'users-create', 'title' => ['vi' => 'Thêm tài khoản', 'en' => 'Create User', 'zh' => '创建用户'], 'link' => 'admin.user.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'roles-group',
                        'title' => ['vi' => 'Vai trò', 'en' => 'Roles', 'zh' => '角色管理'],
                        'icon' => 'userShield',
                        'children' => [
                            ['slug' => 'roles-list', 'title' => ['vi' => 'Danh sách vai trò', 'en' => 'Roles List', 'zh' => '角色列表'], 'link' => 'admin.role.index', 'icon' => 'list'],
                            ['slug' => 'roles-create', 'title' => ['vi' => 'Thêm vai trò', 'en' => 'Create Role', 'zh' => '创建角色'], 'link' => 'admin.role.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'permissions-group',
                        'title' => ['vi' => 'Quyền hạn', 'en' => 'Permissions', 'zh' => '权限管理'],
                        'icon' => 'key',
                        'children' => [
                            ['slug' => 'permissions-list', 'title' => ['vi' => 'Danh sách quyền hạn', 'en' => 'Permissions List', 'zh' => '权限列表'], 'link' => 'admin.permission.index', 'icon' => 'list'],
                            ['slug' => 'permissions-create', 'title' => ['vi' => 'Thêm quyền hạn', 'en' => 'Create Permission', 'zh' => '创建权限'], 'link' => 'admin.permission.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'role-users-group',
                        'title' => ['vi' => 'Gán vai trò người dùng', 'en' => 'Role Users', 'zh' => '用户角色'],
                        'icon' => 'userCheck',
                        'children' => [
                            ['slug' => 'role-users-list', 'title' => ['vi' => 'Danh sách gán vai trò', 'en' => 'Role Users List', 'zh' => '分配列表'], 'link' => 'admin.role-user.index', 'icon' => 'list'],
                            ['slug' => 'role-users-create', 'title' => ['vi' => 'Gán vai trò mới', 'en' => 'Assign Role', 'zh' => '分配角色'], 'link' => 'admin.role-user.create', 'icon' => 'plus'],
                        ],
                    ],
                    [
                        'slug' => 'permission-roles-group',
                        'title' => ['vi' => 'Gán quyền vai trò', 'en' => 'Permission Roles', 'zh' => '角色权限'],
                        'icon' => 'lockCheck',
                        'children' => [
                            ['slug' => 'permission-roles-list', 'title' => ['vi' => 'Danh sách phân quyền', 'en' => 'Permission Roles List', 'zh' => '权限分配'], 'link' => 'admin.permission-role.index', 'icon' => 'list'],
                            ['slug' => 'permission-roles-create', 'title' => ['vi' => 'Gán quyền mới', 'en' => 'Assign Permission', 'zh' => '分配权限'], 'link' => 'admin.permission-role.create', 'icon' => 'plus'],
                        ],
                    ],
                    ['slug' => 'role-menu-permissions', 'title' => ['vi' => 'Phân quyền Menu', 'en' => 'Menu Permissions', 'zh' => '菜单权限'], 'link' => 'admin.role-menu-permissions.index', 'icon' => 'shieldCheck'],
                    ['slug' => 'user-sessions', 'title' => ['vi' => 'Quản lý phiên', 'en' => 'User Sessions', 'zh' => '会话管理'], 'link' => 'admin.user-sessions.index', 'icon' => 'clock'],
                    [
                        'slug' => 'logs-group',
                        'title' => ['vi' => 'Nhật ký hệ thống', 'en' => 'System Logs', 'zh' => '系统日志'],
                        'icon' => 'activity',
                        'children' => [
                            ['slug' => 'activity-logs', 'title' => ['vi' => 'Nhật ký hoạt động', 'en' => 'Activity Logs', 'zh' => '操作日志'], 'link' => 'admin.activity-log.index', 'icon' => 'database'],
                            ['slug' => 'security-logs', 'title' => ['vi' => 'Nhật ký bảo mật', 'en' => 'Security Logs', 'zh' => '安全日志'], 'link' => 'admin.security-log.index', 'icon' => 'shield'],
                        ],
                    ],
                    [
                        'slug' => 'settings-group',
                        'title' => ['vi' => 'Cấu hình & Mẫu', 'en' => 'Settings & Templates', 'zh' => '设置与模板'],
                        'icon' => 'settings',
                        'children' => [
                            ['slug' => 'general-settings', 'title' => ['vi' => 'Cài đặt hệ thống', 'en' => 'System Settings', 'zh' => '系统设置'], 'link' => 'admin.setting.index', 'icon' => 'settings'],
                            ['slug' => 'static-pages', 'title' => ['vi' => 'Trang tĩnh & Điều khoản', 'en' => 'Static Pages', 'zh' => '静态页面'], 'link' => 'admin.pages.index', 'icon' => 'fileCheck'],
                            ['slug' => 'export-templates', 'title' => ['vi' => 'Mẫu xuất dữ liệu', 'en' => 'Export Templates', 'zh' => '导出模板'], 'link' => 'admin.export-templates.index', 'icon' => 'fileSpreadsheet'],
                            ['slug' => 'temple-menus', 'title' => ['vi' => 'Cấu hình Menu', 'en' => 'Menu Configuration', 'zh' => '菜单配置'], 'link' => 'admin.temple-menus.index', 'icon' => 'menu'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
