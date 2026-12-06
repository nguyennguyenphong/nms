import { MantineProvider, createTheme } from '@mantine/core';
import { Notifications } from '@mantine/notifications';
import { Profiler, type ProfilerOnRenderCallback, type ReactNode } from 'react';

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

const reportRender: ProfilerOnRenderCallback = (
    id,
    phase,
    actualDuration,
    baseDuration,
) => {
    if (import.meta.env.DEV) {
        console.debug('[ui-profiler]', {
            id,
            phase,
            actualDuration,
            baseDuration,
        });
    }
};

export default function AppProviders({
    locale = 'vi',
    children,
}: AppProvidersProps) {
    return (
        <MantineProvider theme={theme}>
            <AppDateLocaleProvider locale={locale}>
                <InertiaLoadingProvider>
                    <Notifications position="top-right" />
                    {import.meta.env.DEV ? (
                        <Profiler id="inertia-app" onRender={reportRender}>
                            {children}
                        </Profiler>
                    ) : (
                        children
                    )}
                </InertiaLoadingProvider>
            </AppDateLocaleProvider>
        </MantineProvider>
    );
}
