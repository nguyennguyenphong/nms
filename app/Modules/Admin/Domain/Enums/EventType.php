<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum EventType: string
{
    case Festival = 'festival';
    case BuddhaBirthday = 'buddha_birthday';
    case Vesak = 'vesak';
    case Ullambana = 'ullambana';
    case LunarNewYear = 'lunar_new_year';
    case DeathAnniversary = 'death_anniversary';
    case Commemoration = 'commemoration';
    case Ceremony = 'ceremony';
    case Prayer = 'prayer';
    case Repentance = 'repentance';
    case SutraChanting = 'sutra_chanting';
    case Offering = 'offering';
    case Ordination = 'ordination';
    case Teaching = 'teaching';
    case DharmaPropagation = 'dharma_propagation';
    case SutraLecture = 'sutra_lecture';
    case BuddhistEducation = 'buddhist_education';
    case BuddhistConference = 'buddhist_conference';
    case Retreat = 'retreat';
    case OneDayRetreat = 'one_day_retreat';
    case YouthRetreat = 'youth_retreat';
    case ChildrenRetreat = 'children_retreat';
    case Meditation = 'meditation';
    case MeditationRetreat = 'meditation_retreat';
    case Pilgrimage = 'pilgrimage';
    case TempleVisit = 'temple_visit';
    case BuddhistMeeting = 'buddhist_meeting';
    case MonasticCommunity = 'monastic_community';
    case Charity = 'charity';
    case SocialWork = 'social_work';
    case BloodDonation = 'blood_donation';
    case Environment = 'environment';
    case CommunityService = 'community_service';
    case Cultural = 'cultural';
    case Exhibition = 'exhibition';
    case BookRelease = 'book_release';
    case Announcement = 'announcement';
    case Other = 'other';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeEvent.eventTypes.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this->defaultLabel();
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::Festival => 'Lễ hội Phật giáo',
            self::BuddhaBirthday => 'Đại lễ Phật Đản',
            self::Vesak => 'Đại lễ Vesak',
            self::Ullambana => 'Đại lễ Vu Lan',
            self::LunarNewYear => 'Lễ đầu năm / Tết Nguyên Đán',
            self::DeathAnniversary => 'Lễ húy kỵ / Tưởng niệm',
            self::Commemoration => 'Lễ kỷ niệm',
            self::Ceremony => 'Nghi lễ Phật giáo',
            self::Prayer => 'Lễ cầu an / Cầu siêu',
            self::Repentance => 'Lễ sám hối',
            self::SutraChanting => 'Tụng kinh',
            self::Offering => 'Lễ cúng dường',
            self::Ordination => 'Lễ xuất gia / Truyền giới',
            self::Teaching => 'Thuyết pháp',
            self::DharmaPropagation => 'Hoằng pháp',
            self::SutraLecture => 'Giảng kinh',
            self::BuddhistEducation => 'Giáo dục Phật giáo',
            self::BuddhistConference => 'Hội nghị / Hội thảo Phật giáo',
            self::Retreat => 'Khóa tu',
            self::OneDayRetreat => 'Khóa tu một ngày an lạc',
            self::YouthRetreat => 'Khóa tu tuổi trẻ',
            self::ChildrenRetreat => 'Khóa tu thiếu nhi',
            self::Meditation => 'Thiền định',
            self::MeditationRetreat => 'Khóa tu thiền',
            self::Pilgrimage => 'Hành hương',
            self::TempleVisit => 'Tham quan / Chiêm bái',
            self::BuddhistMeeting => 'Họp mặt Phật tử',
            self::MonasticCommunity => 'Sinh hoạt Tăng đoàn',
            self::Charity => 'Từ thiện',
            self::SocialWork => 'Hoạt động an sinh xã hội',
            self::BloodDonation => 'Hiến máu nhân đạo',
            self::Environment => 'Bảo vệ môi trường',
            self::CommunityService => 'Hoạt động cộng đồng',
            self::Cultural => 'Văn hóa / Nghệ thuật Phật giáo',
            self::Exhibition => 'Triển lãm',
            self::BookRelease => 'Ra mắt sách / Ấn phẩm Phật giáo',
            self::Announcement => 'Thông báo Phật sự',
            self::Other => 'Khác',
        };
    }

    /**
     * @return array{
     *     value: string,
     *     label: string
     * }
     */
    public function toOption(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
        ];
    }

    /**
     * @return list<array{
     *     value: string,
     *     label: string
     * }>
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
