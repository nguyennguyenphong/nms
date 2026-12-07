<?php

namespace App\Modules\Admin\Domain\Enums;

enum EventStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case SCHEDULED = 'scheduled';
    case PUBLISHED = 'published';
    case REJECTED = 'rejected';
    case ARCHIVED = 'archived';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeEvent.eventStatuses.'.$this->value;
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
            self::SCHEDULED => 'info',
            self::PENDING => 'warning',
            self::REJECTED => 'danger',
            self::DRAFT, self::ARCHIVED => 'secondary',
        };
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'Bản nháp',
            self::PENDING => 'Chờ duyệt',
            self::SCHEDULED => 'Đã lên lịch',
            self::PUBLISHED => 'Đã xuất bản',
            self::REJECTED => 'Bị từ chối',
            self::ARCHIVED => 'Đã lưu trữ',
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

    public function description(): string
    {
        return match ($this) {
            self::DRAFT => 'Sự kiện đang được soạn thảo và chưa gửi duyệt.',
            self::PENDING => 'Sự kiện đã được gửi và đang chờ người có thẩm quyền phê duyệt.',
            self::SCHEDULED => 'Sự kiện đã được phê duyệt và thiết lập thời gian xuất bản.',
            self::PUBLISHED => 'Sự kiện đã được xuất bản và hiển thị trên website.',
            self::REJECTED => 'Sự kiện không được phê duyệt và cần được chỉnh sửa hoặc xử lý lại.',
            self::ARCHIVED => 'Sự kiện đã được lưu trữ và không còn được hiển thị công khai.',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
