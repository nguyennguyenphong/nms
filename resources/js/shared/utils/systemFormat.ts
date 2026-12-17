import { usePage } from '@inertiajs/react';
import { useCallback, useMemo } from 'react';

import type { PublicSystemSettings } from '@/shared/providers/AppProviders';

function extractDateParts(
    date: Date,
    timeZone: string,
): { day: string; month: string; year: string; hour: string; minute: string; second: string } {
    const parts = new Intl.DateTimeFormat('en-GB', {
        timeZone,
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    }).formatToParts(date);

    const get = (type: Intl.DateTimeFormatPartTypes) =>
        parts.find((p) => p.type === type)?.value ?? '';

    return {
        day: get('day'),
        month: get('month'),
        year: get('year'),
        hour: get('hour') === '24' ? '00' : get('hour'),
        minute: get('minute'),
        second: get('second'),
    };
}

function parseFlexibleDate(
    input: string | Date,
    configuredFormat?: string,
): Date | null {
    if (input instanceof Date) {
        return Number.isNaN(input.getTime()) ? null : input;
    }

    const trimmed = input.trim();
    if (!trimmed) {
        return null;
    }

    // Handle YYYY/MM/DD or YYYY-MM-DD (with optional HH:mm[:ss])
    const ymdMatch = trimmed.match(
        /^(\d{4})[/-](\d{2})[/-](\d{2})(?:[\sT](\d{2}):(\d{2})(?::(\d{2}))?)?$/,
    );
    if (ymdMatch) {
        const [, yyyy, mm, dd, hh = '00', min = '00', ss = '00'] = ymdMatch;
        const parsed = new Date(`${yyyy}-${mm}-${dd}T${hh}:${min}:${ss}`);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
    }

    // Handle DD/MM/YYYY, DD-MM-YYYY, or MM/DD/YYYY (with optional HH:mm[:ss])
    const dmyOrMdyMatch = trimmed.match(
        /^(\d{2})[/-](\d{2})[/-](\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/,
    );
    if (dmyOrMdyMatch) {
        const [, first, second, yyyy, hh = '00', min = '00', ss = '00'] = dmyOrMdyMatch;
        const isMdy = configuredFormat === 'm/d/Y';
        const mm = isMdy ? first : second;
        const dd = isMdy ? second : first;
        const parsed = new Date(`${yyyy}-${mm}-${dd}T${hh}:${min}:${ss}`);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
    }

    const parsed = new Date(trimmed);
    return Number.isNaN(parsed.getTime()) ? null : parsed;
}

const CURRENCY_LOCALE_MAP: Record<string, string> = {
    VND: 'vi-VN',
    USD: 'en-US',
    EUR: 'de-DE',
    JPY: 'ja-JP',
};

export function resolveSystemNumberLocale(
    settings?: PublicSystemSettings['general'],
    fallbackLocale?: string,
): string {
    const currency =
        typeof settings?.currency === 'string' && settings.currency.trim() !== ''
            ? settings.currency.trim().toUpperCase()
            : '';

    if (currency && CURRENCY_LOCALE_MAP[currency]) {
        return CURRENCY_LOCALE_MAP[currency];
    }

    return fallbackLocale && fallbackLocale.trim() !== ''
        ? fallbackLocale
        : 'vi-VN';
}

/**
 * Format a date string or Date instance according to system general settings.
 */
export function formatSystemDate(
    input: string | Date | null | undefined,
    settings?: PublicSystemSettings['general'],
): string {
    if (!input) {
        return '—';
    }

    const format =
        typeof settings?.date_format === 'string' && settings.date_format.trim() !== ''
            ? settings.date_format
            : 'd/m/Y';
    const date = parseFlexibleDate(input, format);
    if (!date) {
        return String(input);
    }

    const timeZone =
        typeof settings?.timezone === 'string' && settings.timezone.trim() !== ''
            ? settings.timezone
            : 'Asia/Ho_Chi_Minh';

    const { day, month, year } = extractDateParts(date, timeZone);

    return format
        .replace('Y', year)
        .replace('m', month)
        .replace('d', day);
}

/**
 * Format a date-time string or Date instance according to system date_format and timezone.
 */
export function formatSystemDateTime(
    input: string | Date | null | undefined,
    settings?: PublicSystemSettings['general'],
): string {
    if (!input) {
        return '—';
    }

    const format =
        typeof settings?.date_format === 'string' && settings.date_format.trim() !== ''
            ? settings.date_format
            : 'd/m/Y';
    const date = parseFlexibleDate(input, format);
    if (!date) {
        return String(input);
    }

    const timeZone =
        typeof settings?.timezone === 'string' && settings.timezone.trim() !== ''
            ? settings.timezone
            : 'Asia/Ho_Chi_Minh';

    const { day, month, year, hour, minute, second } = extractDateParts(
        date,
        timeZone,
    );

    const datePart = format
        .replace('Y', year)
        .replace('m', month)
        .replace('d', day);

    return `${datePart} ${hour}:${minute}:${second}`;
}

/**
 * Format a numeric value according to the configured system settings.
 */
export function formatSystemNumber(
    value: number | string | null | undefined,
    settings?: PublicSystemSettings['general'],
    options?: Intl.NumberFormatOptions,
    fallbackLocale?: string,
): string {
    if (value === null || value === undefined || value === '') {
        return '—';
    }

    const numeric = typeof value === 'number' ? value : Number(value);
    if (!Number.isFinite(numeric)) {
        return String(value);
    }

    const numberLocale = resolveSystemNumberLocale(settings, fallbackLocale);

    return new Intl.NumberFormat(numberLocale, options).format(numeric);
}

/**
 * Format a numeric amount according to the configured system currency.
 */
export function formatSystemCurrency(
    amount: number | string | null | undefined,
    settings?: PublicSystemSettings['general'],
    fallbackLocale?: string,
): string {
    if (amount === null || amount === undefined || amount === '') {
        return '—';
    }

    const numeric = typeof amount === 'number' ? amount : Number(amount);
    if (!Number.isFinite(numeric)) {
        return String(amount);
    }

    const currency =
        typeof settings?.currency === 'string' && settings.currency.trim() !== ''
            ? settings.currency.trim().toUpperCase()
            : 'VND';

    const numberLocale = resolveSystemNumberLocale(settings, fallbackLocale);

    try {
        return new Intl.NumberFormat(numberLocale, {
            style: 'currency',
            currency,
            maximumFractionDigits: currency === 'VND' || currency === 'JPY' ? 0 : 2,
        }).format(numeric);
    } catch {
        return `${numeric.toLocaleString(numberLocale)} ${currency}`;
    }
}

/**
 * Hook returning system-configured date, datetime, number, and currency formatters.
 */
export function useSystemFormat() {
    const pageProps = usePage().props as {
        locale?: string;
        systemSettings?: PublicSystemSettings;
    };
    const general = pageProps.systemSettings?.general;
    const locale = pageProps.locale;
    const numberLocale = resolveSystemNumberLocale(general, locale);

    const numberFormat = useMemo(
        () => new Intl.NumberFormat(numberLocale),
        [numberLocale],
    );

    const formatDate = useCallback(
        (value: string | Date | null | undefined) =>
            formatSystemDate(value, general),
        [general],
    );
    const formatDateTime = useCallback(
        (value: string | Date | null | undefined) =>
            formatSystemDateTime(value, general),
        [general],
    );
    const formatNumber = useCallback(
        (
            value: number | string | null | undefined,
            options?: Intl.NumberFormatOptions,
        ) => formatSystemNumber(value, general, options, locale),
        [general, locale],
    );
    const formatCurrency = useCallback(
        (amount: number | string | null | undefined) =>
            formatSystemCurrency(amount, general, locale),
        [general, locale],
    );

    return {
        dateFormat: general?.date_format ?? 'd/m/Y',
        timezone: general?.timezone ?? 'Asia/Ho_Chi_Minh',
        currency: general?.currency ?? 'VND',
        numberLocale,
        numberFormat,
        formatDate,
        formatDateTime,
        formatNumber,
        formatCurrency,
    };
}
