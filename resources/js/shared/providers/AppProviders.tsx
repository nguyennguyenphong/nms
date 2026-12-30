import { router } from '@inertiajs/react';
import {
    MantineProvider,
    createTheme,
    localStorageColorSchemeManager,
    type MantineColorsTuple,
} from '@mantine/core';
import { Notifications } from '@mantine/notifications';
import { useEffect, useMemo, useState, type ReactNode } from 'react';

import GlobalErrorListener from '@/shared/errors/GlobalErrorListener';
import AppDateLocaleProvider from '@/shared/providers/AppDateLocaleProvider';
import InertiaLoadingProvider from '@/shared/providers/InertiaLoadingProvider';
import { clearUserScopedStorage } from '@/shared/storage/safeStorage';
import AppErrorBoundary from '@/shared/ui/feedback/AppErrorBoundary';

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
    initialIsAdmin?: boolean;
    children: ReactNode;
}

const DEFAULT_FONT_STACK =
    "'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'";

const HEX_COLOR_RE = /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/;

function parseHexRgb(hex: string): [number, number, number] {
    const clean = hex.slice(1);
    const expanded =
        clean.length === 3
            ? clean
                  .split('')
                  .map((c) => c + c)
                  .join('')
            : clean;

    return [
        parseInt(expanded.slice(0, 2), 16),
        parseInt(expanded.slice(2, 4), 16),
        parseInt(expanded.slice(4, 6), 16),
    ];
}

function mixHex(
    rgb: [number, number, number],
    target: [number, number, number],
    weight: number,
): string {
    const channel = (i: 0 | 1 | 2) =>
        Math.round(rgb[i] * (1 - weight) + target[i] * weight)
            .toString(16)
            .padStart(2, '0');

    return `#${channel(0)}${channel(1)}${channel(2)}`;
}

function buildBrandScale(hex: string): MantineColorsTuple {
    const rgb = parseHexRgb(hex);
    const white: [number, number, number] = [255, 255, 255];
    const black: [number, number, number] = [0, 0, 0];

    return [
        mixHex(rgb, white, 0.9),
        mixHex(rgb, white, 0.78),
        mixHex(rgb, white, 0.62),
        mixHex(rgb, white, 0.45),
        mixHex(rgb, white, 0.28),
        mixHex(rgb, white, 0.14),
        hex,
        mixHex(rgb, black, 0.12),
        mixHex(rgb, black, 0.24),
        mixHex(rgb, black, 0.36),
    ];
}

const colorSchemeManager = localStorageColorSchemeManager({
    key: 'mantine-color-scheme-value',
});

export default function AppProviders({
    locale = 'vi',
    initialSystemSettings,
    initialIsAdmin = false,
    children,
}: AppProvidersProps) {
    const [systemSettings, setSystemSettings] = useState<PublicSystemSettings>(
        initialSystemSettings ?? {},
    );
    const [isAdminPage, setIsAdminPage] = useState<boolean>(initialIsAdmin);

    useEffect(() => {
        if (typeof window === 'undefined') {
            return;
        }

        let previousUserId: string | number | null | undefined;
        const removeListener = router.on('success', (event) => {
            const componentName = event.detail.page.component;
            setIsAdminPage(
                typeof componentName === 'string' &&
                    componentName.startsWith('admin/'),
            );

            const adminProps = event.detail.page.props.admin as
                | { user?: { id?: number | string } | null }
                | undefined;
            const currentUserId = adminProps?.user?.id ?? null;
            if (
                previousUserId !== undefined &&
                previousUserId !== null &&
                previousUserId !== currentUserId
            ) {
                clearUserScopedStorage(String(previousUserId));
            }
            previousUserId = currentUserId;

            const nextSettings = event.detail.page.props.systemSettings as
                | PublicSystemSettings
                | undefined;
            if (!nextSettings) {
                return;
            }
            setSystemSettings((prev) =>
                JSON.stringify(prev) === JSON.stringify(nextSettings)
                    ? prev
                    : nextSettings,
            );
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

    const rawPrimaryColor =
        typeof appearance?.primary_color === 'string'
            ? appearance.primary_color.trim()
            : '';
    const primaryColorHex = HEX_COLOR_RE.test(rawPrimaryColor)
        ? rawPrimaryColor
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
            root.style.setProperty('--app-light-font-color', fontColor);
        } else {
            root.style.removeProperty('--app-light-font-color');
        }
        document.body.style.removeProperty('color');

        if (primaryColorHex) {
            root.style.setProperty('--app-primary-color', primaryColorHex);
        } else {
            root.style.removeProperty('--app-primary-color');
        }
    }, [fontFamily, fontSizePx, fontColor, primaryColorHex]);

    const theme = useMemo(
        () =>
            createTheme({
                defaultRadius: 'md',
                cursorType: 'pointer',
                fontFamily,
                ...(primaryColorHex
                    ? {
                        colors: { brand: buildBrandScale(primaryColorHex) },
                        primaryColor: 'brand',
                        primaryShade: 6,
                    }
                    : {}),
            }),
        [fontFamily, primaryColorHex],
    );

    return (
        <MantineProvider
            theme={theme}
            defaultColorScheme="light"
            colorSchemeManager={colorSchemeManager}
            forceColorScheme={isAdminPage ? undefined : 'light'}
        >
            <AppDateLocaleProvider locale={locale}>
                <InertiaLoadingProvider>
                    <Notifications position="top-right" />
                    <GlobalErrorListener />
                    <AppErrorBoundary>{children}</AppErrorBoundary>
                </InertiaLoadingProvider>
            </AppDateLocaleProvider>
        </MantineProvider>
    );
}
