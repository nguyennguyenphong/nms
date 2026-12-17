<?php

declare(strict_types=1);

namespace App\Modules\Common\Application\Services\Setting;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SystemSettingService
{
    public const PUBLIC_CACHE_KEY = 'settings:public:runtime';

    private const PUBLIC_GROUPS = ['general', 'appearance'];

    private const ALLOWED_DATE_FORMATS = ['d/m/Y', 'Y/m/d', 'Y-m-d', 'm/d/Y', 'd-m-Y'];

    public function getDateFormat(string $default = 'Y-m-d'): string
    {
        $configured = $this->get('date_format');
        if (is_string($configured) && in_array($configured, self::ALLOWED_DATE_FORMATS, true)) {
            return $configured;
        }

        return $default;
    }

    public function getDateTimeFormat(string $defaultDate = 'Y-m-d', string $timeFormat = 'H:i:s'): string
    {
        return $this->getDateFormat($defaultDate).' '.$timeFormat;
    }

    public function getTimezone(): string
    {
        $fallback = (string) config('app.timezone', 'Asia/Ho_Chi_Minh');
        $configured = $this->get('timezone');

        if (is_string($configured) && $configured !== '' && in_array($configured, timezone_identifiers_list(), true)) {
            return $configured;
        }

        return $fallback !== '' ? $fallback : 'Asia/Ho_Chi_Minh';
    }

    public function getCurrency(): string
    {
        $configured = $this->get('currency');
        if (is_string($configured) && trim($configured) !== '') {
            return strtoupper(trim($configured));
        }

        return 'VND';
    }

    public function formatNumber(float|int|string $value, ?int $decimals = null): string
    {
        $numeric = (float) $value;
        $currency = $this->getCurrency();
        $isVndOrJpy = in_array($currency, ['VND', 'JPY'], true);
        $resolvedDecimals = $decimals ?? ($isVndOrJpy ? 0 : 2);

        return $currency === 'VND' || $currency === 'EUR'
            ? number_format($numeric, $resolvedDecimals, ',', '.')
            : number_format($numeric, $resolvedDecimals, '.', ',');
    }

    public function formatCurrency(float|int|string $amount, ?string $currency = null): string
    {
        $resolvedCurrency = $currency !== null && trim($currency) !== ''
            ? strtoupper(trim($currency))
            : $this->getCurrency();

        $numeric = (float) $amount;
        $decimals = in_array($resolvedCurrency, ['VND', 'JPY'], true) ? 0 : 2;
        $formatted = ($resolvedCurrency === 'VND' || $resolvedCurrency === 'EUR')
            ? number_format($numeric, $decimals, ',', '.')
            : number_format($numeric, $decimals, '.', ',');

        $symbol = match ($resolvedCurrency) {
            'VND' => 'VNĐ',
            'USD' => 'USD',
            'EUR' => 'EUR',
            'JPY' => 'JPY',
            default => $resolvedCurrency,
        };

        return "{$formatted} {$symbol}";
    }

    /**
     * Retrieve a typed setting value with request/cache memoization.
     */
    public function get(string $keyName, mixed $default = null): mixed
    {
        try {
            $cached = Cache::remember(
                "setting:{$keyName}",
                now()->addHours(6),
                static function () use ($keyName): array {
                    if (! Schema::hasTable('settings')) {
                        return ['found' => false, 'value' => null];
                    }

                    $setting = Setting::query()
                        ->where('key_name', $keyName)
                        ->first();

                    if ($setting === null) {
                        return ['found' => false, 'value' => null];
                    }

                    return ['found' => true, 'value' => $setting->value];
                }
            );

            return ($cached['found'] ?? false) ? ($cached['value'] ?? $default) : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * Return non-encrypted general and appearance settings for Inertia runtime sharing.
     *
     * @return array{
     *     appearance: array<string, mixed>,
     *     general: array<string, mixed>
     * }
     */
    public function getPublicSettings(): array
    {
        $defaults = [
            'appearance' => [],
            'general' => [],
        ];

        try {
            return Cache::remember(
                self::PUBLIC_CACHE_KEY,
                now()->addHours(6),
                static function () use ($defaults): array {
                    if (! Schema::hasTable('settings')) {
                        return $defaults;
                    }

                    $rows = Setting::query()
                        ->whereIn('group_name', self::PUBLIC_GROUPS)
                        ->where('is_encrypted', false)
                        ->get(['key_name', 'group_name', 'type', 'value', 'is_encrypted']);

                    $result = $defaults;
                    foreach ($rows as $row) {
                        $group = (string) $row->group_name;
                        if (isset($result[$group])) {
                            $result[$group][$row->key_name] = $row->value;
                        }
                    }

                    return $result;
                }
            );
        } catch (\Throwable) {
            return $defaults;
        }
    }

    /**
     * Invalidate all cached setting entries for a key and public runtime bundle.
     */
    public function clearCache(?string $keyName = null): void
    {
        Cache::forget('admin:settings:all');
        Cache::forget(self::PUBLIC_CACHE_KEY);

        if ($keyName !== null && $keyName !== '') {
            Cache::forget("setting:{$keyName}");
        }
    }
}
