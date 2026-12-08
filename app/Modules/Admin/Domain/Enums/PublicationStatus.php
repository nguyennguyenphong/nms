<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum PublicationStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNews.newsStatuses.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this->defaultLabel();
    }

    public function badge(): string
    {
        return match ($this) {
            self::PUBLISHED => 'success',
            self::DRAFT => 'warning',
            self::ARCHIVED => 'secondary',
        };
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'Bản nháp',
            self::PUBLISHED => 'Đã xuất bản',
            self::ARCHIVED => 'Đã lưu trữ',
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
            static fn (self $status): array => $status->toOption(),
            self::cases()
        );
    }
}
