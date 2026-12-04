import type {
    TranslationOptions,
} from '@/shared/i18n/types';

import type { AdminTranslations } from '@/shared/types/admin-translations';

type TranslationKey = string & {};

export function translate(
    translations: AdminTranslations,
    key: TranslationKey,
    replacements?: TranslationOptions,
): string {
    const value = key
        .split('.')
        .reduce<unknown>((current, segment) => {
            if (
                current === null ||
                typeof current !== 'object' ||
                !(segment in current)
            ) {
                return undefined;
            }

            return (current as Record<string, unknown>)[segment];
        }, translations);

    if (typeof value !== 'string') {
        if (import.meta.env.DEV) {
            console.warn(`[i18n] Missing translation: ${key}`);
        }

        return key;
    }

    if (!replacements) {
        return value;
    }

    return value.replace(
        /:([a-zA-Z_][a-zA-Z0-9_]*)/g,
        (placeholder, name: string) => {
            return name in replacements
                ? String(replacements[name])
                : placeholder;
        },
    );
}
