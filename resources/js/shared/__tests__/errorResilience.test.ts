import { describe, expect, it, vi } from 'vitest';

import { normalizeAppError } from '@/shared/errors/normalizeError';
import { executeWithResilience } from '@/shared/errors/retry';

describe('normalizeAppError & executeWithResilience', () => {
    it('classifies HTTP status codes into distinct enterprise error categories', () => {
        expect(normalizeAppError({ status: 419 }).kind).toBe('authentication');
        expect(normalizeAppError({ status: 403 }).kind).toBe('authorization');
        expect(normalizeAppError({ status: 404 }).kind).toBe('not_found');
        expect(normalizeAppError({ status: 409 }).kind).toBe('conflict');
        expect(normalizeAppError({ status: 429 }).retryable).toBe(true);
        expect(normalizeAppError({ status: 503 }).kind).toBe('server');

        const validation = normalizeAppError({
            status: 422,
            errors: {
                title: ['Tiêu đề không hợp lệ.'],
                slug: 'Slug đã tồn tại.',
            },
        });
        expect(validation.kind).toBe('validation');
        expect(validation.fieldErrors).toEqual({
            title: 'Tiêu đề không hợp lệ.',
            slug: 'Slug đã tồn tại.',
        });
    });

    it('retries transient failures on idempotent GET requests', async () => {
        let attempts = 0;
        const result = await executeWithResilience(
            async () => {
                attempts += 1;
                if (attempts < 2) {
                    throw { status: 503, message: 'Temporary outage' };
                }
                return 'recovered';
            },
            { method: 'get', maxRetries: 2, baseDelayMs: 5, maxDelayMs: 15 },
        );

        expect(result).toBe('recovered');
        expect(attempts).toBe(2);
    });

    it('never automatically retries non-idempotent POST requests', async () => {
        const operation = vi.fn(async () => {
            throw { status: 503, message: 'Server busy' };
        });

        await expect(
            executeWithResilience(operation, {
                method: 'post',
                maxRetries: 3,
                baseDelayMs: 5,
            }),
        ).rejects.toThrow('Server busy');

        expect(operation).toHaveBeenCalledTimes(1);
    });
});
