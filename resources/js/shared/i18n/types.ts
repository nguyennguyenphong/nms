import type { AdminTranslations } from '@/shared/types/admin-translations';

export type SupportedLocale = 'vi' | 'en' | 'zh';

export interface LocaleOption {
    value: SupportedLocale;
    label: string;
}

export interface TranslationOptions {
    [key: string]: string | number;
}

export interface TranslationProps {
    admin: AdminTranslations;
}
