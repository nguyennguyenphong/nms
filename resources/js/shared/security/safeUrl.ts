const SAFE_PROTOCOLS = new Set(['http:', 'https:', 'mailto:', 'tel:']);

export function isSafeUrl(url: string | null | undefined): url is string {
    if (typeof url !== 'string') {
        return false;
    }

    const trimmed = url.trim();
    if (trimmed === '') {
        return false;
    }

    // Reject protocol-relative URLs or control characters
    // eslint-disable-next-line no-control-regex
    if (trimmed.startsWith('//') || /[\u0000-\u001F\u007F]/.test(trimmed)) {
        return false;
    }

    if (trimmed.startsWith('/') || trimmed.startsWith('#') || trimmed.startsWith('?')) {
        return true;
    }

    try {
        const parsed = new URL(trimmed);
        return SAFE_PROTOCOLS.has(parsed.protocol.toLowerCase());
    } catch {
        return false;
    }
}

export function isSafeInternalPath(url: string | null | undefined): url is string {
    if (typeof url !== 'string') {
        return false;
    }
    const trimmed = url.trim();
    return (
        trimmed.startsWith('/') &&
        !trimmed.startsWith('//') &&
        // eslint-disable-next-line no-control-regex
        !/[\u0000-\u001F\u007F]/.test(trimmed)
    );
}

export function sanitizeUrl(
    url: string | null | undefined,
    fallback = '#',
): string {
    return isSafeUrl(url) ? url.trim() : fallback;
}
