<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum DharmaVoiceMediaType: string
{
    case VIDEO = 'video';
    case AUDIO = 'audio';
    case TEXT = 'text';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.dharmaVoice.mediaTypes.'.$this->value, [], $locale);
    }

    /**
     * Allowed upload file extensions for this media type.
     *
     * @return list<string>
     */
    public function allowedExtensions(): array
    {
        return match ($this) {
            self::VIDEO => ['mp4', 'webm'],
            self::AUDIO => ['mp3', 'wav', 'ogg', 'm4a', 'aac'],
            self::TEXT => ['pdf'],
        };
    }

    public function allowedMimesRule(): string
    {
        return implode(',', $this->allowedExtensions());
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
            static fn (self $type): array => $type->toOption(),
            self::cases()
        );
    }
}
