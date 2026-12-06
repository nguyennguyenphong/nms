import { useEffect, useState } from 'react';

let tinyMceLoadPromise: Promise<void> | null = null;

function resolveTinyMceApiKey(explicitKey?: string): string {
    if (explicitKey && explicitKey.trim() !== '') {
        return explicitKey.trim();
    }

    const envKey = import.meta.env.VITE_TINYMCE_API_KEY as string | undefined;
    return envKey && envKey.trim() !== '' ? envKey.trim() : 'no-api-key';
}

function loadTinyMceScript(apiKey: string): Promise<void> {
    if (typeof window === 'undefined') {
        return Promise.resolve();
    }

    if ((window as unknown as { tinymce?: unknown }).tinymce) {
        return Promise.resolve();
    }

    if (tinyMceLoadPromise) {
        return tinyMceLoadPromise;
    }

    tinyMceLoadPromise = new Promise<void>((resolve, reject) => {
        const script = document.createElement('script');
        script.src = `https://cdn.tiny.cloud/1/${encodeURIComponent(apiKey)}/tinymce/7/tinymce.min.js`;
        script.referrerPolicy = 'origin';
        script.async = true;
        script.onload = () => resolve();
        script.onerror = () => {
            tinyMceLoadPromise = null;
            reject(new Error('Không thể tải TinyMCE từ CDN.'));
        };
        document.head.appendChild(script);
    });

    return tinyMceLoadPromise;
}

export function useTinyMceScript(explicitApiKey?: string) {
    const [ready, setReady] = useState(
        typeof window !== 'undefined' &&
            Boolean((window as unknown as { tinymce?: unknown }).tinymce),
    );
    const [loadError, setLoadError] = useState<string | null>(null);

    useEffect(() => {
        if (ready) return;

        const apiKey = resolveTinyMceApiKey(explicitApiKey);
        let cancelled = false;

        loadTinyMceScript(apiKey)
            .then(() => {
                if (!cancelled) {
                    setReady(true);
                }
            })
            .catch((err: unknown) => {
                if (!cancelled) {
                    setLoadError(
                        err instanceof Error
                            ? err.message
                            : 'Không thể khởi tạo TinyMCE.',
                    );
                }
            });

        return () => {
            cancelled = true;
        };
    }, [explicitApiKey, ready]);

    return { ready, loadError };
}
