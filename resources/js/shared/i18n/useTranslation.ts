import { usePage } from '@inertiajs/react';

import { translate } from '@/shared/i18n/translate';

export function useTranslation() {
    const { translations } = usePage().props;

    return {
        t: (
            key: string,
            replacements?: Record<string, string | number>,
        ) => translate(
            translations.admin,
            key,
            replacements,
        ),
    };
}
