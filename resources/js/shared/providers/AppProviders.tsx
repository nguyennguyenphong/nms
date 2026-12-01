import { MantineProvider, createTheme } from '@mantine/core';
import { Notifications } from '@mantine/notifications';
import { Profiler, type ProfilerOnRenderCallback, type ReactNode } from 'react';

const theme = createTheme({
    primaryColor: 'blue',
    fontFamily: 'Inter, sans-serif',
    defaultRadius: 'md',
    cursorType: 'pointer',
});

interface AppProvidersProps {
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

export default function AppProviders({ children }: AppProvidersProps) {
    return (
        <MantineProvider theme={theme}>
            <Notifications position="top-right" />
            {import.meta.env.DEV ? (
                <Profiler id="inertia-app" onRender={reportRender}>
                    {children}
                </Profiler>
            ) : children}
        </MantineProvider>
    );
}
