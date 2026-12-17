import { usePage } from '@inertiajs/react';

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

function parseFlexibleDate(input: string | Date): Date | null {
    if (input instanceof Date) {
        return Number.isNaN(input.getTime()) ? null : input;
    }

    const trimmed = input.trim();
    if (!trimmed) {
        return null;
    }

    // Handle pre-formatted d/m/Y (or d-m-Y) strings safely
    const dmyMatch = trimmed.match(
        /^(\d{2})[/-](\d{2})[/-](\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/,
    );
    if (dmyMatch) {
        const [, dd, mm, yyyy, hh = '00', min = '00', ss = '00'] = dmyMatch;
        const parsed = new Date(`${yyyy}-${mm}-${dd}T${hh}:${min}:${ss}`);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
    }

    const parsed = new Date(trimmed);
    return Number.isNaN(parsed.getTime()) ? null : parsed;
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

    const date = parseFlexibleDate(input);
    if (!date) {
        return String(input);
    }

    const timeZone =
        typeof settings?.timezone === 'string' && settings.timezone.trim() !== ''
            ? settings.timezone
            : 'Asia/Ho_Chi_Minh';
    const format =
        typeof settings?.date_format === 'string' && settings.date_format.trim() !== ''
            ? settings.date_format
            : 'd/m/Y';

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

    const date = parseFlexibleDate(input);
    if (!date) {
        return String(input);
    }

    const timeZone =
        typeof settings?.timezone === 'string' && settings.timezone.trim() !== ''
            ? settings.timezone
            : 'Asia/Ho_Chi_Minh';
    const format =
        typeof settings?.date_format === 'string' && settings.date_format.trim() !== ''
            ? settings.date_format
            : 'd/m/Y';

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
 * Format a numeric amount according to the configured system currency.
 */
export function formatSystemCurrency(
    amount: number | string | null | undefined,
    settings?: PublicSystemSettings['general'],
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
            ? settings.currency
            : 'VND';

    const locale = currency === 'VND' ? 'vi-VN' : 'en-US';

    try {
        return new Intl.NumberFormat(locale, {
            style: 'currency',
            currency,
            maximumFractionDigits: currency === 'VND' || currency === 'JPY' ? 0 : 2,
        }).format(numeric);
    } catch {
        return `${numeric.toLocaleString(locale)} ${currency}`;
    }
}

/**
 * Hook returning system-configured date, datetime, and currency formatters.
 */
export function useSystemFormat() {
    const pageProps = usePage().props as {
        systemSettings?: PublicSystemSettings;
    };
    const general = pageProps.systemSettings?.general;

    return {
        dateFormat: general?.date_format ?? 'd/m/Y',
        timezone: general?.timezone ?? 'Asia/Ho_Chi_Minh',
        currency: general?.currency ?? 'VND',
        formatDate: (value: string | Date | null | undefined) =>
            formatSystemDate(value, general),
        formatDateTime: (value: string | Date | null | undefined) =>
            formatSystemDateTime(value, general),
        formatCurrency: (amount: number | string | null | undefined) =>
            formatSystemCurrency(amount, general),
    };
}
