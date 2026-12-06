import { MantineProvider, createTheme } from '@mantine/core';
import { Notifications } from '@mantine/notifications';
import { type ReactNode } from 'react';

import AppDateLocaleProvider from '@/shared/providers/AppDateLocaleProvider';
import InertiaLoadingProvider from '@/shared/providers/InertiaLoadingProvider';

const theme = createTheme({
    defaultRadius: 'md',
    cursorType: 'pointer',
});

interface AppProvidersProps {
    locale?: string | null;
    children: ReactNode;
}

export default function AppProviders({
    locale = 'vi',
    children,
}: AppProvidersProps) {
    return (
        <MantineProvider theme={theme}>
            <AppDateLocaleProvider locale={locale}>
                <InertiaLoadingProvider>
                    <Notifications position="top-right" />
                    {children}
                </InertiaLoadingProvider>
            </AppDateLocaleProvider>
        </MantineProvider>
    );
}
