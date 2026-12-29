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
        return (string) trans('admin.templeEvent.eventTypes.'.$this->value, [], $locale);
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
