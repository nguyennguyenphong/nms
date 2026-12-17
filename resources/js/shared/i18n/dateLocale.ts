import 'dayjs/locale/en';
import 'dayjs/locale/vi';
import 'dayjs/locale/zh-cn';

import type { DatesProviderProps } from '@mantine/dates';
import type { SupportedLocale } from '@/shared/types/admin';

export type DayjsLocaleCode = 'vi' | 'zh-cn' | 'en';

export interface DateLocaleConfig {
    appLocale: SupportedLocale;
    dayjsLocale: DayjsLocaleCode;
    firstDayOfWeek: DatesProviderProps['settings'] extends { firstDayOfWeek?: infer T }
        ? NonNullable<T>
        : 0 | 1 | 2 | 3 | 4 | 5 | 6;
    dateFormat: string;
    dateTimeFormat: string;
    timePlaceholder: string;
}

const DATE_LOCALE_CONFIGS: Record<SupportedLocale, DateLocaleConfig> = {
    vi: {
        appLocale: 'vi',
        dayjsLocale: 'vi',
        firstDayOfWeek: 1, // Thứ 2
        dateFormat: 'DD-MM-YYYY',
        dateTimeFormat: 'DD-MM-YYYY HH:mm',
        timePlaceholder: 'Chọn giờ',
    },
    zh: {
        appLocale: 'zh',
        dayjsLocale: 'zh-cn',
        firstDayOfWeek: 1, // 周一
        dateFormat: 'YYYY-MM-DD',
        dateTimeFormat: 'YYYY-MM-DD HH:mm',
        timePlaceholder: '选择时间',
    },
    en: {
        appLocale: 'en',
        dayjsLocale: 'en',
        firstDayOfWeek: 0, // Sunday
        dateFormat: 'MM-DD-YYYY',
        dateTimeFormat: 'MM-DD-YYYY hh:mm A',
        timePlaceholder: 'Select time',
    },
};

export function resolveSupportedLocale(locale?: string | null): SupportedLocale {
    if (locale === 'vi' || locale === 'zh' || locale === 'en') {
        return locale;
    }

    if (locale?.startsWith('zh')) {
        return 'zh';
    }

    if (locale?.startsWith('en')) {
        return 'en';
    }

    return 'vi';
}

const PHP_TO_DAYJS_DATE_FORMAT: Record<string, string> = {
    'd/m/Y': 'DD/MM/YYYY',
    'Y/m/d': 'YYYY/MM/DD',
    'Y-m-d': 'YYYY-MM-DD',
    'm/d/Y': 'MM/DD/YYYY',
    'd-m-Y': 'DD-MM-YYYY',
};

export function phpDateFormatToDayjs(phpFormat?: string | null): string | null {
    if (!phpFormat) {
        return null;
    }

    return PHP_TO_DAYJS_DATE_FORMAT[phpFormat.trim()] ?? null;
}

export function getDateLocaleConfig(
    locale?: string | null,
    systemDateFormat?: string | null,
): DateLocaleConfig {
    const resolved = resolveSupportedLocale(locale);
    const base = DATE_LOCALE_CONFIGS[resolved];
    const dayjsFormat = phpDateFormatToDayjs(systemDateFormat);

    if (!dayjsFormat) {
        return base;
    }

    return {
        ...base,
        dateFormat: dayjsFormat,
        dateTimeFormat: `${dayjsFormat} HH:mm`,
    };
}

export function buildDatesProviderSettings(
    locale?: string | null,
): NonNullable<DatesProviderProps['settings']> {
    const config = getDateLocaleConfig(locale);

    return {
        locale: config.dayjsLocale,
        firstDayOfWeek: config.firstDayOfWeek,
        weekendDays: [0, 6],
    };
}
