<?php

namespace App\Modules\Admin\Domain\Enums;

enum CharityActivityType: string
{
    case DIFFICULT_CIRCUMSTANCES = 'difficult_circumstances';
    case DISASTER_RELIEF = 'disaster_relief';
    case SOCIAL_WELFARE = 'social_welfare';
    case EDUCATION = 'education';
    case HEALTHCARE = 'healthcare';
    case ELDERLY_SUPPORT = 'elderly_support';
    case CHILDREN_SUPPORT = 'children_support';
    case DISABILITY_SUPPORT = 'disability_support';
    case HOMELESS_SUPPORT = 'homeless_support';
    case SPECIAL_CIRCUMSTANCES = 'special_circumstances';
    case CHARITY_GIFTS = 'charity_gifts';
    case SCHOLARSHIPS = 'scholarships';
    case CHARITY_MEALS = 'charity_meals';
    case BLOOD_DONATION = 'blood_donation';
    case HOUSING_SUPPORT = 'housing_support';
    case COMMUNITY_CONSTRUCTION = 'community_construction';
    case ENVIRONMENT = 'environment';
    case TREE_PLANTING = 'tree_planting';
    case REMOTE_AREA_SUPPORT = 'remote_area_support';
    case ETHNIC_COMMUNITY_SUPPORT = 'ethnic_community_support';
    case EMERGENCY_RELIEF = 'emergency_relief';
    case COMMUNITY_SERVICE = 'community_service';
    case VOLUNTEER = 'volunteer';
    case HUMANITARIAN = 'humanitarian';
    case OTHER = 'other';

    public function label(?string $locale = null): string
    {
        $key = 'admin.charityActivity.types.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this->defaultLabel();
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::DIFFICULT_CIRCUMSTANCES => 'Hoàn cảnh khó khăn',
            self::DISASTER_RELIEF => 'Cứu trợ thiên tai',
            self::SOCIAL_WELFARE => 'An sinh xã hội',
            self::EDUCATION => 'Giáo dục',
            self::HEALTHCARE => 'Y tế & Sức khỏe',
            self::ELDERLY_SUPPORT => 'Hỗ trợ người cao tuổi',
            self::CHILDREN_SUPPORT => 'Hỗ trợ trẻ em',
            self::DISABILITY_SUPPORT => 'Hỗ trợ người khuyết tật',
            self::HOMELESS_SUPPORT => 'Hỗ trợ người vô gia cư',
            self::SPECIAL_CIRCUMSTANCES => 'Hoàn cảnh đặc biệt',
            self::CHARITY_GIFTS => 'Trao quà từ thiện',
            self::SCHOLARSHIPS => 'Học bổng khuyến học',
            self::CHARITY_MEALS => 'Cơm từ thiện / Bếp ăn 0đ',
            self::BLOOD_DONATION => 'Hiến máu nhân đạo',
            self::HOUSING_SUPPORT => 'Xây dựng nhà tình thương',
            self::COMMUNITY_CONSTRUCTION => 'Xây dựng công trình dân sinh',
            self::ENVIRONMENT => 'Bảo vệ môi trường',
            self::TREE_PLANTING => 'Trồng cây gây rừng',
            self::REMOTE_AREA_SUPPORT => 'Hỗ trợ vùng sâu vùng xa',
            self::ETHNIC_COMMUNITY_SUPPORT => 'Hỗ trợ đồng bào dân tộc',
            self::EMERGENCY_RELIEF => 'Cứu trợ khẩn cấp',
            self::COMMUNITY_SERVICE => 'Phụng sự cộng đồng',
            self::VOLUNTEER => 'Tình nguyện viên',
            self::HUMANITARIAN => 'Nhân đạo',
            self::OTHER => 'Khác',
        };
    }

    /**
     * @return array{value: string, label: string}
     */
    public function toOption(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $case): array => $case->toOption(),
            self::cases(),
        );
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
