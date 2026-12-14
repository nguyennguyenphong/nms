<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels;

use JsonSerializable;

/**
 * Base class for presentation ViewModels.
 *
 * Enforces array serialization and provides shared datetime formatting helpers.
 */
abstract class BaseViewModel implements JsonSerializable
{
    /**
     * Convert the ViewModel to a serializable array representation.
     *
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    protected static function formatNullableDatetime(?string $datetime): ?string
    {
        if ($datetime === null || $datetime === '') {
            return null;
        }

        return formatDatetime($datetime);
    }
}
