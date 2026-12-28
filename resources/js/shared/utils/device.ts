/**
 * Format a raw HTTP User-Agent string into a concise browser and OS label.
 */
export function formatUserAgentLabel(
    userAgent: string | null | undefined,
): string {
    if (!userAgent || userAgent.trim() === '') {
        return '-';
    }

    const browser = userAgent.includes('Edg/')
        ? 'Edge'
        : userAgent.includes('Chrome/')
          ? 'Chrome'
          : userAgent.includes('Firefox/')
            ? 'Firefox'
            : userAgent.includes('Safari/')
              ? 'Safari'
              : 'Browser';

    const os = userAgent.includes('Mac OS X')
        ? 'macOS'
        : userAgent.includes('Windows')
          ? 'Windows'
          : userAgent.includes('iPhone') || userAgent.includes('iPad')
            ? 'iOS'
            : userAgent.includes('Android')
              ? 'Android'
              : userAgent.includes('Linux')
                ? 'Linux'
                : 'Device';

    return `${browser} · ${os}`;
}
