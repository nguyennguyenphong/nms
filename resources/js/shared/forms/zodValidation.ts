import type { ZodType } from 'zod';

import type { FieldErrorAliasMap } from '@/shared/types/forms';

export type ZodValidationResult<T> =
    | { readonly success: true; readonly data: T }
    | { readonly success: false; readonly errors: Record<string, string> };

export function validateWithZod<T>(
    schema: ZodType<T>,
    values: unknown,
): ZodValidationResult<T> {
    const parsed = schema.safeParse(values);
    if (parsed.success) {
        return {
            success: true,
            data: parsed.data,
        };
    }

    const errors: Record<string, string> = {};
    for (const issue of parsed.error.issues) {
        const pathKey =
            issue.path.length > 0 ? issue.path.map(String).join('.') : '_form';
        if (!errors[pathKey]) {
            errors[pathKey] = issue.message;
        }
        const rootKey = issue.path[0];
        if (typeof rootKey === 'string' && !errors[rootKey]) {
            errors[rootKey] = issue.message;
        }
    }

    return {
        success: false,
        errors,
    };
}

/**
 * Merges server-side Laravel validation errors (including nested dot-notation keys
 * like `content_setting.meta_title` or `media.0`) with client-side Zod validation errors.
 */
export function mergeFormErrors<TValues extends Record<string, unknown>>(
    serverErrors: Partial<Record<string, string>>,
    clientErrors: Record<string, string>,
    aliases?: FieldErrorAliasMap<TValues>,
): Partial<Record<keyof TValues & string, string>> & Record<string, string | undefined> {
    const merged: Record<string, string | undefined> = {
        ...serverErrors,
        ...clientErrors,
    };

    if (aliases) {
        for (const [field, aliasKeys] of Object.entries(aliases)) {
            if (merged[field] || !aliasKeys) {
                continue;
            }
            for (const aliasKey of aliasKeys) {
                if (merged[aliasKey]) {
                    merged[field] = merged[aliasKey];
                    break;
                }
            }
        }
    }

    // Automatically map single-segment trailing keys for common Laravel nested bags
    // (e.g. `content_setting.meta_title` -> `meta_title`, `images.0` -> `images`)
    for (const [key, message] of Object.entries(serverErrors)) {
        if (!message || !key.includes('.')) {
            continue;
        }
        const segments = key.split('.');
        const first = segments[0];
        const last = segments.at(-1);

        if (first && !merged[first] && /^\d+$/.test(segments[1] ?? '')) {
            merged[first] = message;
        }
        if (
            first === 'content_setting' &&
            last &&
            !merged[last]
        ) {
            merged[last] = message;
        }
    }

    return merged as Partial<Record<keyof TValues & string, string>> &
        Record<string, string | undefined>;
}
