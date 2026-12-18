import { usePage } from '@inertiajs/react';
import { Box, Skeleton, Text } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

interface TurnstileRenderOptions {
    sitekey: string;
    language?: string;
    theme?: 'light' | 'dark' | 'auto';
    callback?: (token: string) => void;
    'expired-callback'?: () => void;
    'error-callback'?: () => void;
}

interface TurnstileApi {
    render: (container: HTMLElement, options: TurnstileRenderOptions) => string;
    reset: (widgetId: string) => void;
    remove: (widgetId: string) => void;
}

declare global {
    interface Window {
        turnstile?: TurnstileApi;
    }
}

const TURNSTILE_SCRIPT_SRC = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
let scriptPromise: Promise<TurnstileApi | null> | null = null;

function loadTurnstileScript(): Promise<TurnstileApi | null> {
    if (typeof window === 'undefined') {
        return Promise.resolve(null);
    }

    if (window.turnstile) {
        return Promise.resolve(window.turnstile);
    }

    if (scriptPromise) {
        return scriptPromise;
    }

    scriptPromise = new Promise((resolve) => {
        const existingScript = document.querySelector<HTMLScriptElement>(
            `script[src="${TURNSTILE_SCRIPT_SRC}"]`,
        );

        if (existingScript) {
            if (window.turnstile) {
                resolve(window.turnstile);
                return;
            }
            existingScript.addEventListener('load', () => resolve(window.turnstile ?? null), {
                once: true,
            });
            existingScript.addEventListener('error', () => {
                scriptPromise = null;
                resolve(null);
            }, { once: true });
            return;
        }

        const script = document.createElement('script');
        script.src = TURNSTILE_SCRIPT_SRC;
        script.async = true;
        script.defer = true;
        script.onload = () => resolve(window.turnstile ?? null);
        script.onerror = () => {
            scriptPromise = null;
            resolve(null);
        };
        document.head.appendChild(script);
    });

    return scriptPromise;
}

export interface TurnstileFieldProps {
    error?: string;
    resetKey?: number;
    onTokenChange: (token: string) => void;
}

export default function TurnstileField({
    error,
    resetKey = 0,
    onTokenChange,
}: TurnstileFieldProps) {
    const { turnstile, locale } = usePage().props;
    const containerRef = useRef<HTMLDivElement | null>(null);
    const widgetIdRef = useRef<string | null>(null);
    const onTokenChangeRef = useRef(onTokenChange);
    const [ready, setReady] = useState(() => typeof window !== 'undefined' && Boolean(window.turnstile));

    useEffect(() => {
        onTokenChangeRef.current = onTokenChange;
    }, [onTokenChange]);

    const enabled = Boolean(turnstile?.enabled && turnstile.siteKey);
    const siteKey = turnstile?.siteKey ?? '';

    useEffect(() => {
        if (!enabled || !siteKey) {
            return;
        }

        let cancelled = false;

        void loadTurnstileScript().then((api) => {
            if (cancelled || !api || !containerRef.current) {
                return;
            }

            if (widgetIdRef.current) {
                api.remove(widgetIdRef.current);
                widgetIdRef.current = null;
            }

            widgetIdRef.current = api.render(containerRef.current, {
                sitekey: siteKey,
                language: locale,
                theme: 'light',
                callback: (token) => onTokenChangeRef.current(token),
                'expired-callback': () => onTokenChangeRef.current(''),
                'error-callback': () => onTokenChangeRef.current(''),
            });
            setReady(true);
        });

        return () => {
            cancelled = true;
            if (widgetIdRef.current && window.turnstile) {
                window.turnstile.remove(widgetIdRef.current);
                widgetIdRef.current = null;
            }
        };
    }, [enabled, siteKey, locale]);

    useEffect(() => {
        if (resetKey === 0 || !widgetIdRef.current || !window.turnstile) {
            return;
        }

        window.turnstile.reset(widgetIdRef.current);
        onTokenChangeRef.current('');
    }, [resetKey]);

    if (!enabled) {
        return null;
    }

    return (
        <Box>
            <Box pos="relative" mih={65}>
                {!ready && <Skeleton height={65} radius="md" />}
                <div ref={containerRef} />
            </Box>
            {error && (
                <Text c="red" size="xs" mt={4}>
                    {error}
                </Text>
            )}
        </Box>
    );
}
