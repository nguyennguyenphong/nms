import { router } from '@inertiajs/react';
import { MantineProvider, createTheme } from '@mantine/core';
import { Notifications } from '@mantine/notifications';
import { useEffect, useMemo, useState, type ReactNode } from 'react';

import AppDateLocaleProvider from '@/shared/providers/AppDateLocaleProvider';
import InertiaLoadingProvider from '@/shared/providers/InertiaLoadingProvider';

export interface PublicSystemSettings {
    appearance?: {
        font_family?: string;
        font_size?: string | number;
        font_color?: string;
        primary_color?: string;
        [key: string]: unknown;
    };
    general?: {
        timezone?: string;
        date_format?: string;
        currency?: string;
        [key: string]: unknown;
    };
}

interface AppProvidersProps {
    locale?: string | null;
    initialSystemSettings?: PublicSystemSettings;
    children: ReactNode;
}

const DEFAULT_FONT_STACK =
    "'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'";

export default function AppProviders({
    locale = 'vi',
    initialSystemSettings,
    children,
}: AppProvidersProps) {
    const [systemSettings, setSystemSettings] = useState<PublicSystemSettings>(
        initialSystemSettings ?? {},
    );

    useEffect(() => {
        if (typeof window === 'undefined') {
            return;
        }

        const removeListener = router.on('success', (event) => {
            const nextSettings = event.detail.page.props.systemSettings as
                | PublicSystemSettings
                | undefined;
            if (nextSettings) {
                setSystemSettings(nextSettings);
            }
        });

        return () => {
            removeListener();
        };
    }, []);

    const appearance = systemSettings.appearance;
    const rawFontFamily =
        typeof appearance?.font_family === 'string'
            ? appearance.font_family.trim()
            : '';
    const fontFamily =
        rawFontFamily !== ''
            ? `'${rawFontFamily}', ${DEFAULT_FONT_STACK}`
            : DEFAULT_FONT_STACK;

    const parsedFontSize = Number(appearance?.font_size);
    const fontSizePx =
        Number.isFinite(parsedFontSize) && parsedFontSize >= 12 && parsedFontSize <= 24
            ? `${parsedFontSize}px`
            : null;

    const rawFontColor =
        typeof appearance?.font_color === 'string'
            ? appearance.font_color.trim()
            : '';
    const fontColor = /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/.test(
        rawFontColor,
    )
        ? rawFontColor
        : null;

    useEffect(() => {
        if (typeof document === 'undefined') {
            return;
        }

        const root = document.documentElement;
        root.style.setProperty('--font-sans', fontFamily);
        document.body.style.fontFamily = fontFamily;

        if (fontSizePx) {
            root.style.fontSize = fontSizePx;
        } else {
            root.style.removeProperty('font-size');
        }

        if (fontColor) {
            document.body.style.color = fontColor;
        } else {
            document.body.style.removeProperty('color');
        }
    }, [fontFamily, fontSizePx, fontColor]);

    const theme = useMemo(
        () =>
            createTheme({
                defaultRadius: 'md',
                cursorType: 'pointer',
                fontFamily,
            }),
        [fontFamily],
    );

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
