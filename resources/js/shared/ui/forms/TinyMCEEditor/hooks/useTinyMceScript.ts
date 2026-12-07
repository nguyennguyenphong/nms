import { useEffect, useState } from 'react';

const JSDELIVR_TINYMCE_GPL_URL =
    'https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js';

let tinyMceLoadPromise: Promise<void> | null = null;
let loadedSourceType: 'cloud' | 'gpl' = 'gpl';

function resolveTinyMceSource(explicitKey?: string): {
    src: string;
    sourceType: 'cloud' | 'gpl';
} {
    const customScriptUrl = import.meta.env.VITE_TINYMCE_SCRIPT_URL as
        | string
        | undefined;
    if (customScriptUrl && customScriptUrl.trim() !== '') {
        return { src: customScriptUrl.trim(), sourceType: 'gpl' };
    }

    const candidateKey =
        explicitKey?.trim() ||
        (import.meta.env.VITE_TINYMCE_API_KEY as string | undefined)?.trim() ||
        '';

    if (candidateKey !== '' && candidateKey !== 'no-api-key') {
        return {
            src: `https://cdn.tiny.cloud/1/${encodeURIComponent(candidateKey)}/tinymce/7/tinymce.min.js`,
            sourceType: 'cloud',
        };
    }

    return {
        src: JSDELIVR_TINYMCE_GPL_URL,
        sourceType: 'gpl',
    };
}

function loadTinyMceScript(src: string, sourceType: 'cloud' | 'gpl'): Promise<void> {
    if (typeof window === 'undefined') {
        return Promise.resolve();
    }

    if ((window as unknown as { tinymce?: unknown }).tinymce) {
        return Promise.resolve();
    }

    if (tinyMceLoadPromise) {
        return tinyMceLoadPromise;
    }

    loadedSourceType = sourceType;
    tinyMceLoadPromise = new Promise<void>((resolve, reject) => {
        const existingScript = document.querySelector<HTMLScriptElement>(
            `script[data-tinymce-loader="true"]`,
        );

        if (existingScript) {
            existingScript.addEventListener('load', () => resolve(), { once: true });
            existingScript.addEventListener(
                'error',
                () => {
                    tinyMceLoadPromise = null;
                    reject(new Error('Không thể tải TinyMCE từ CDN.'));
                },
                { once: true },
            );
            return;
        }

        const script = document.createElement('script');
        script.src = src;
        script.referrerPolicy = 'origin';
        script.async = true;
        script.dataset.tinymceLoader = 'true';
        script.onload = () => resolve();
        script.onerror = () => {
            tinyMceLoadPromise = null;
            script.remove();
            reject(new Error('Không thể tải TinyMCE. Vui lòng kiểm tra kết nối mạng hoặc cấu hình script.'));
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
        if (ready) {
            return;
        }

        const { src, sourceType } = resolveTinyMceSource(explicitApiKey);
        let cancelled = false;

        loadTinyMceScript(src, sourceType)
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

    return {
        ready,
        loadError,
        isGplSource: loadedSourceType === 'gpl',
    };
}
