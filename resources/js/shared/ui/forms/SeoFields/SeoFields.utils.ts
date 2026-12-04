export const SEO_LIMITS = {
    title: {
        min: 30,
        max: 60,
    },
    description: {
        min: 120,
        max: 160,
    },
} as const;

export function getSeoLengthStatus(
    value: string,
    min: number,
    max: number,
): 'short' | 'optimal' | 'long' {
    if (value.length < min) {
        return 'short';
    }

    if (value.length > max) {
        return 'long';
    }

    return 'optimal';
}
