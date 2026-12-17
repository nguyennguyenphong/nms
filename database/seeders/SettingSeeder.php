<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed default enterprise system settings without overwriting existing values.
     */
    public function run(): void
    {
        $defaults = [
            [
                'key_name' => 'timezone',
                'group_name' => 'general',
                'type' => 'select',
                'options' => [
                    ['value' => 'Asia/Ho_Chi_Minh', 'label' => 'Asia/Ho_Chi_Minh (GMT+7)'],
                    ['value' => 'Asia/Bangkok', 'label' => 'Asia/Bangkok (GMT+7)'],
                    ['value' => 'Asia/Tokyo', 'label' => 'Asia/Tokyo (GMT+9)'],
                    ['value' => 'UTC', 'label' => 'UTC (GMT+0)'],
                    ['value' => 'America/New_York', 'label' => 'America/New_York (EST/EDT)'],
                    ['value' => 'Europe/London', 'label' => 'Europe/London (GMT/BST)'],
                ],
                'value' => 'Asia/Ho_Chi_Minh',
                'description' => 'Múi giờ mặc định của hệ thống.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'date_format',
                'group_name' => 'general',
                'type' => 'select',
                'options' => [
                    ['value' => 'd/m/Y', 'label' => 'DD/MM/YYYY (d/m/Y)'],
                    ['value' => 'Y/m/d', 'label' => 'YYYY/MM/DD (Y/m/d)'],
                    ['value' => 'Y-m-d', 'label' => 'YYYY-MM-DD (Y-m-d)'],
                    ['value' => 'm/d/Y', 'label' => 'MM/DD/YYYY (m/d/Y)'],
                    ['value' => 'd-m-Y', 'label' => 'DD-MM-YYYY (d-m-Y)'],
                ],
                'value' => 'd/m/Y',
                'description' => 'Định dạng hiển thị ngày tháng trên toàn hệ thống.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'currency',
                'group_name' => 'general',
                'type' => 'select',
                'options' => [
                    ['value' => 'VND', 'label' => 'VND (₫ - Việt Nam Đồng)'],
                    ['value' => 'USD', 'label' => 'USD ($ - US Dollar)'],
                    ['value' => 'EUR', 'label' => 'EUR (€ - Euro)'],
                    ['value' => 'JPY', 'label' => 'JPY (¥ - Japanese Yen)'],
                ],
                'value' => 'VND',
                'description' => 'Đơn vị tiền tệ mặc định khi định dạng số tiền.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'font_family',
                'group_name' => 'appearance',
                'type' => 'select',
                'options' => [
                    ['value' => 'Instrument Sans', 'label' => 'Instrument Sans (Mặc định)'],
                    ['value' => 'Inter', 'label' => 'Inter'],
                    ['value' => 'Helvetica', 'label' => 'Helvetica'],
                    ['value' => 'Arial', 'label' => 'Arial'],
                    ['value' => 'Be Vietnam Pro', 'label' => 'Be Vietnam Pro'],
                    ['value' => 'Roboto', 'label' => 'Roboto'],
                    ['value' => 'Noto Serif', 'label' => 'Noto Serif'],
                ],
                'value' => 'Instrument Sans',
                'description' => 'Phông chữ chính áp dụng cho giao diện hệ thống.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'font_size',
                'group_name' => 'appearance',
                'type' => 'select',
                'options' => [
                    ['value' => '13', 'label' => '13px (Nhỏ gọn)'],
                    ['value' => '14', 'label' => '14px (Tiêu chuẩn)'],
                    ['value' => '15', 'label' => '15px (Vừa)'],
                    ['value' => '16', 'label' => '16px (Lớn)'],
                    ['value' => '18', 'label' => '18px (Rất lớn)'],
                ],
                'value' => '14',
                'description' => 'Cỡ chữ cơ bản (px) của giao diện.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'font_color',
                'group_name' => 'appearance',
                'type' => 'color',
                'options' => null,
                'value' => '#1f2937',
                'description' => 'Màu chữ chính mặc định trên giao diện.',
                'is_encrypted' => false,
            ],
            [
                'key_name' => 'primary_color',
                'group_name' => 'appearance',
                'type' => 'color',
                'options' => null,
                'value' => '#228be6',
                'description' => 'Màu chủ đạo của các nút và thành phần tương tác.',
                'is_encrypted' => false,
            ],
        ];

        foreach ($defaults as $item) {
            Setting::query()->firstOrCreate(
                ['key_name' => $item['key_name']],
                $item
            );
        }

        app(SystemSettingService::class)->clearCache();
    }
}
