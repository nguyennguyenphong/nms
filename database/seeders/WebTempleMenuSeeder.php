<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cấu hình Menu cho Cổng Thông Tin Phật Tử / Client (guard_name = 'web').
 *
 * Lưu ý: Seeder này CHỈ xóa & nạp lại các bản ghi có guard_name = 'web',
 * không ảnh hưởng đến menu của trang quản trị (guard_name = 'admin').
 */
class WebTempleMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = DB::table('users')->first();
        $adminId = $adminUser ? (int) $adminUser->id : 1;
        $now = now();

        // Xóa riêng menu web cũ để tránh trùng lặp khi seed lại nhiều lần
        DB::table('temple_menus')
            ->where('guard_name', 'web')
            ->delete();

        $menus = $this->webMenuTree();

        foreach ($menus as $rootOrder => $rootMenu) {
            $rootId = $this->insertWebMenu(
                node: $rootMenu,
                parentId: null,
                depth: 0,
                order: $rootOrder + 1,
                adminId: $adminId,
                now: $now,
            );

            foreach ($rootMenu['children'] ?? [] as $childOrder => $childMenu) {
                $this->insertWebMenu(
                    node: $childMenu,
                    parentId: $rootId,
                    depth: 1,
                    order: $childOrder + 1,
                    adminId: $adminId,
                    now: $now,
                );
            }
        }
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function insertWebMenu(
        array $node,
        ?int $parentId,
        int $depth,
        int $order,
        int $adminId,
        mixed $now,
    ): int {
        return (int) DB::table('temple_menus')->insertGetId([
            'title' => json_encode($node['title'], JSON_UNESCAPED_UNICODE),
            'slug' => $node['slug'],
            'link' => $node['link'] ?? null,
            'icon' => $node['icon'] ?? 'flower',
            'target' => $node['target'] ?? '_self',
            'parent_id' => $parentId,
            'display_order' => $order,
            'depth' => $depth,
            'guard_name' => 'web',
            'visibility' => $node['visibility'] ?? 'all',
            'type' => $node['type'] ?? 'custom',
            'is_active' => $node['is_active'] ?? true,
            'is_system' => $node['is_system'] ?? false,
            'created_by' => $adminId,
            'updated_by' => $adminId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * ==========================================================================
     * [HƯỚNG DẪN CHỈNH SỬA & QUẢN LÝ MENU CLIENT TRONG TƯƠNG LAI]
     * ==========================================================================
     * 1. Sửa bằng code: Chỉnh sửa cấu trúc mảng bên dưới (thêm/bớt mục, đổi link,
     *    đổi thứ tự, bật/tắt is_active), sau đó chạy lệnh:
     *    `php artisan db:seed --class=WebTempleMenuSeeder`
     *
     * 2. Sửa trực tiếp trên giao diện Admin:
     *    Vào Admin -> Quản lý Menu -> Lọc theo Guard = "web" để thêm/sửa/ẩn hiện
     *    hoặc kéo thả thứ tự hiển thị cho từng mục menu của Phật tử.
     *
     * 3. Quy ước trường dữ liệu:
     *    - `slug`: Mã định danh duy nhất (không trùng).
     *    - `link`: Đường dẫn route web tương ứng (khớp với `routes/web.php`).
     *    - `visibility`: 'all' (ai cũng thấy) | 'auth_only' (đã đăng nhập) | 'guest_only' (chưa đăng nhập).
     *    - `is_system`: true nếu là mục cốt lõi cần hạn chế xóa nhầm trong Admin.
     * ==========================================================================
     *
     * @return array<int, array<string, mixed>>
     */
    private function webMenuTree(): array
    {
        return [
            // [CLIENT_MENU_EDIT_START]
            [
                'slug' => 'web-home',
                'title' => ['vi' => 'Trang chủ', 'en' => 'Home', 'zh' => '首页'],
                'link' => '/',
                'icon' => 'home',
                'is_system' => true,
            ],
            [
                'slug' => 'web-introduction',
                'title' => ['vi' => 'Giới thiệu', 'en' => 'About Temple', 'zh' => '寺院简介'],
                'link' => '/gioi-thieu',
                'icon' => 'building',
                'children' => [
                    [
                        'slug' => 'web-temple-info',
                        'title' => ['vi' => 'Tổng quan & Lịch sử Tự viện', 'en' => 'Temple History', 'zh' => '寺院历史'],
                        'link' => '/gioi-thieu',
                        'icon' => 'info',
                    ],
                    [
                        'slug' => 'web-monastics',
                        'title' => ['vi' => 'Chư Tăng Ni', 'en' => 'Monastics', 'zh' => '僧众'],
                        'link' => '/tang-ni',
                        'icon' => 'users',
                    ],
                ],
            ],
            [
                'slug' => 'web-news',
                'title' => ['vi' => 'Tin tức & Phật sự', 'en' => 'News & Activities', 'zh' => '佛事新闻'],
                'link' => '/tin-tuc',
                'icon' => 'news',
            ],
            [
                'slug' => 'web-dharma',
                'title' => ['vi' => 'Pháp âm & Kinh tạng', 'en' => 'Dharma & Scriptures', 'zh' => '法音经典'],
                'link' => '/phap-am',
                'icon' => 'book',
            ],
            [
                'slug' => 'web-retreats',
                'title' => ['vi' => 'Nghi lễ & Khóa tu', 'en' => 'Rituals & Retreats', 'zh' => '法会禅修'],
                'link' => '/nghi-le-khoa-tu',
                'icon' => 'calendarEvent',
                'children' => [
                    [
                        'slug' => 'web-retreat-schedule',
                        'title' => ['vi' => 'Lịch Khóa tu & Đại lễ', 'en' => 'Retreat Schedule', 'zh' => '禅修日程'],
                        'link' => '/nghi-le-khoa-tu',
                        'icon' => 'calendar',
                    ],
                    [
                        'slug' => 'web-refuge-registration',
                        'title' => ['vi' => 'Đăng ký Quy y Tam Bảo', 'en' => 'Refuge Registration', 'zh' => '皈依登记'],
                        'link' => '/dang-ky-quy-y',
                        'icon' => 'heart',
                        'is_system' => true,
                    ],
                    [
                        'slug' => 'web-volunteer-registration',
                        'title' => ['vi' => 'Đăng ký Phụng sự (Tình nguyện)', 'en' => 'Volunteer Registration', 'zh' => '义工报名'],
                        'link' => '/dang-ky-tinh-nguyen',
                        'icon' => 'users',
                        'is_system' => true,
                    ],
                ],
            ],
            [
                'slug' => 'web-monastics-root',
                'title' => ['vi' => 'Chư Tăng Ni', 'en' => 'Monastics', 'zh' => '僧众'],
                'link' => '/tang-ni',
                'icon' => 'abbot',
            ],
            [
                'slug' => 'web-gallery',
                'title' => ['vi' => 'Thư viện Ảnh', 'en' => 'Gallery', 'zh' => '寺院相册'],
                'link' => '/thu-vien-anh',
                'icon' => 'photo',
            ],
            [
                'slug' => 'web-faq',
                'title' => ['vi' => 'Hỏi đáp Phật pháp', 'en' => 'FAQ', 'zh' => '佛法问答'],
                'link' => '/hoi-dap',
                'icon' => 'helpCircle',
            ],
            [
                'slug' => 'web-account',
                'title' => ['vi' => 'Tài khoản Phật tử', 'en' => 'My Account', 'zh' => '居士中心'],
                'link' => '/tai-khoan-ca-nhan',
                'icon' => 'user',
                'visibility' => 'auth_only',
                'is_system' => true,
            ],
            // [CLIENT_MENU_EDIT_END]
        ];
    }
}
