export function getXsrfToken(): string {
    if (typeof document === 'undefined') {
        return '';
    }
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match?.[1] ? decodeURIComponent(match[1]) : '';
}

export function isSafeActionUrl(url: string | null | undefined): boolean {
    if (!url) {
        return false;
    }

    return /^(\/(?!\/)|https?:\/\/)/i.test(url);
}
