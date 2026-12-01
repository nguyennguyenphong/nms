<?php

namespace Database\Seeders;

use App\Models\DonationFund;
use Illuminate\Database\Seeder;

class DonationFundSeeder extends Seeder
{
    /**
     * Run the database seeds for standard temple donation funds.
     */
    public function run(): void
    {
        $funds = [
            [
                'fund_name' => 'Quỹ Tam Bảo',
                'description' => 'Quỹ cúng dường Tam Bảo (Phật, Pháp, Tăng) chung tại Chùa Long Khánh.',
                'goal_amount' => 0,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'fund_name' => 'Quỹ Xây dựng & Trùng tu',
                'description' => 'Quỹ cúng dường xây dựng, đại trùng tu Chánh điện và các công trình tự viện.',
                'goal_amount' => 1000000000,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'fund_name' => 'Quỹ Từ thiện Xã hội',
                'description' => 'Quỹ cứu trợ đồng bào lũ lụt, hỗ trợ hoàn cảnh khó khăn và khuyến học.',
                'goal_amount' => 200000000,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'fund_name' => 'Quỹ Phóng sanh',
                'description' => 'Quỹ tổ chức các đợt đại lễ phóng sanh cầu an, nuôi dưỡng lòng từ bi.',
                'goal_amount' => 50000000,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'fund_name' => 'Quỹ Cúng dường Trai Tăng',
                'description' => 'Quỹ cúng dường trai phạn, tứ sự cúng dường chư tôn đức Tăng Ni nhân các dịp đại lễ.',
                'goal_amount' => 100000000,
                'raised_amount' => 0,
                'is_active' => true,
                'display_order' => 5,
            ],
        ];

        foreach ($funds as $fundData) {
            DonationFund::firstOrCreate(
                ['fund_name' => $fundData['fund_name']],
                $fundData
            );
        }
    }
}
