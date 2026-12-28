<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum CommentTargetType: string
{
    case TempleNews = 'temple_news';
    case TempleEvent = 'temple_event';
    case Retreat = 'retreat';
    case DharmaVoice = 'dharma_voice';
    case TempleScripture = 'temple_scripture';
    case TempleGallery = 'temple_gallery';
    case CharityActivity = 'charity_activity';

    public function label(?string $locale = null): string
    {
        $key = 'admin.comments.targetTypes.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::TempleNews => 'Tin tức & Phật sự',
            self::TempleEvent => 'Sự kiện chùa',
            self::Retreat => 'Khóa tu & Nghi lễ',
            self::DharmaVoice => 'Pháp âm',
            self::TempleScripture => 'Kinh điển',
            self::TempleGallery => 'Thư viện hình ảnh',
            self::CharityActivity => 'Hoạt động từ thiện',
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
