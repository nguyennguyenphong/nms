<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder cấu hình Menu cho Cổng Thông Tin Phật Tử / Client (guard_name = 'web').
 *
 * Menu được tinh gọn thành 5 nhóm chính quan trọng, gộp các chức năng liên quan.
 * Các cổng đăng ký theo đợt (Quy y Tam Bảo, Phụng sự) sẽ chỉ hiển thị với user
 * khi Admin mở đợt đăng ký tương ứng ở backend.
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
     * 3. Quy ước các mục mở theo trạng thái Backend:
     *    - `web-refuge-registration` (/dang-ky-quy-y): chỉ hiển thị khi có Đợt Quy y đang mở.
     *    - `web-volunteer-registration` (/dang-ky-tinh-nguyen): chỉ hiển thị khi có Ban Phụng sự đang mở.
     *    - `web-account` (/tai-khoan-ca-nhan): `visibility => 'auth_only'` (chỉ hiện khi đã đăng nhập).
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
                'slug' => 'web-temple-group',
                'title' => ['vi' => 'Tự viện', 'en' => 'Temple', 'zh' => '寺院'],
                'link' => '/gioi-thieu',
                'icon' => 'building',
                'children' => [
                    [
                        'slug' => 'web-introduction',
                        'title' => ['vi' => 'Giới thiệu Tự viện', 'en' => 'About Temple', 'zh' => '寺院简介'],
                        'link' => '/gioi-thieu',
                        'icon' => 'info',
                    ],
                    [
                        'slug' => 'web-monastics',
                        'title' => ['vi' => 'Chư Tăng Ni', 'en' => 'Monastics', 'zh' => '僧众'],
                        'link' => '/tang-ni',
                        'icon' => 'abbot',
                    ],
                    [
                        'slug' => 'web-faq',
                        'title' => ['vi' => 'Hỏi đáp Phật pháp', 'en' => 'FAQ', 'zh' => '佛法问答'],
                        'link' => '/hoi-dap',
                        'icon' => 'helpCircle',
                    ],
                ],
            ],
            [
                'slug' => 'web-dharma-voice',
                'title' => ['vi' => 'Pháp âm & Kinh tạng', 'en' => 'Dharma & Scriptures', 'zh' => '法音经典'],
                'link' => '/phap-am',
                'icon' => 'book',
                'is_system' => true,
            ],
            [
                'slug' => 'web-practice-group',
                'title' => ['vi' => 'Nghi lễ & Khóa tu', 'en' => 'Rituals & Retreats', 'zh' => '法会禅修'],
                'link' => '/nghi-le-khoa-tu',
                'icon' => 'flower',
                'children' => [
                    [
                        'slug' => 'web-ritual-retreat',
                        'title' => ['vi' => 'Lịch Nghi lễ & Khóa tu', 'en' => 'Rituals & Retreats', 'zh' => '法会禅修'],
                        'link' => '/nghi-le-khoa-tu',
                        'icon' => 'calendarEvent',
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
                        'title' => ['vi' => 'Đăng ký Phụng sự', 'en' => 'Volunteer Registration', 'zh' => '义工报名'],
                        'link' => '/dang-ky-tinh-nguyen',
                        'icon' => 'users',
                        'is_system' => true,
                    ],
                ],
            ],
            [
                'slug' => 'web-news-group',
                'title' => ['vi' => 'Tin tức & Thư viện', 'en' => 'News & Gallery', 'zh' => '新闻相册'],
                'link' => '/tin-tuc',
                'icon' => 'news',
                'children' => [
                    [
                        'slug' => 'web-news',
                        'title' => ['vi' => 'Tin tức & Phật sự', 'en' => 'News & Activities', 'zh' => '佛事新闻'],
                        'link' => '/tin-tuc',
                        'icon' => 'article',
                    ],
                    [
                        'slug' => 'web-gallery',
                        'title' => ['vi' => 'Thư viện Hình ảnh', 'en' => 'Photo Gallery', 'zh' => '寺院相册'],
                        'link' => '/thu-vien-anh',
                        'icon' => 'photo',
                    ],
                ],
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
