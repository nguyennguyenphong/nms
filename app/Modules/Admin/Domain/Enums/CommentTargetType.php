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
        return (string) trans('admin.comments.targetTypes.'.$this->value, [], $locale);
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
