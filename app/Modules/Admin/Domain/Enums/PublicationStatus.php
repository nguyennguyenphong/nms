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
        return (string) trans('admin.templeNews.newsStatuses.'.$this->value, [], $locale);
    }

    public function badge(): string
    {
        return match ($this) {
            self::PUBLISHED => 'success',
            self::ARCHIVED => 'danger',
            self::DRAFT => 'warning',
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
     * @return array<int, array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $status): array => $status->toOption(),
            self::cases()
        );
    }
}
