import { useMemo, type ReactNode } from 'react';
import { DatesProvider } from '@mantine/dates';

import type { SupportedLocale } from '@/shared/types/admin';
import { buildDatesProviderSettings } from '@/shared/i18n/dateLocale';

interface AppDateLocaleProviderProps {
    locale?: SupportedLocale | string | null;
    children: ReactNode;
}

export default function AppDateLocaleProvider({
    locale = 'vi',
    children,
}: AppDateLocaleProviderProps) {
    const settings = useMemo(
        () => buildDatesProviderSettings(locale ?? 'vi'),
        [locale],
    );

    return <DatesProvider settings={settings}>{children}</DatesProvider>;
}
