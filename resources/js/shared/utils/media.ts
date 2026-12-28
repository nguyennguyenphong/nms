/**
 * Resolve a stored relative asset path (e.g. "storage/avatars/...") or URL
 * into a browser-loadable path without duplicating leading slashes.
 */
export function resolvePublicAssetUrl(
    path: string | null | undefined,
): string | undefined {
    if (typeof path !== 'string') {
        return undefined;
    }

    const trimmed = path.trim();
    if (trimmed === '') {
        return undefined;
    }

    if (
        trimmed.startsWith('http://') ||
        trimmed.startsWith('https://') ||
        trimmed.startsWith('/') ||
        trimmed.startsWith('data:') ||
        trimmed.startsWith('blob:')
    ) {
        return trimmed;
    }

    return `/${trimmed}`;
}
