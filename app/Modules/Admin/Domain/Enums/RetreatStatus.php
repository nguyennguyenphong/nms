<?php

namespace App\Modules\Admin\Domain\Enums;

enum RetreatStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(?string $locale = null): string
    {
        $key = 'admin.stats.'.$this->value;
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
            self::ONGOING => 'info',
            self::COMPLETED => 'secondary',
            self::CANCELLED => 'danger',
            self::DRAFT => 'warning',
        };
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'Lưu nháp',
            self::PUBLISHED => 'Công khai',
            self::ONGOING => 'Đang diễn ra',
            self::COMPLETED => 'Hoàn thành',
            self::CANCELLED => 'Đã hủy',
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
}
