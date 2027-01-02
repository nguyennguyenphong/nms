import { normalizeAppError } from '@/shared/errors/normalizeError';
import type { HttpMethod } from '@/shared/types/api';

const IDEMPOTENT_METHODS = new Set<HttpMethod>(['get', 'put', 'delete']);

export interface RetryOptions {
    maxRetries?: number;
    baseDelayMs?: number;
    maxDelayMs?: number;
    method?: HttpMethod;
    idempotent?: boolean;
    signal?: AbortSignal;
    timeoutMs?: number;
}

function sleep(ms: number, signal?: AbortSignal): Promise<void> {
    return new Promise((resolve, reject) => {
        if (signal?.aborted) {
            reject(signal.reason ?? new DOMException('Aborted', 'AbortError'));
            return;
        }

        const timer = setTimeout(() => {
            signal?.removeEventListener('abort', onAbort);
            resolve();
        }, ms);

        function onAbort() {
            clearTimeout(timer);
            reject(signal?.reason ?? new DOMException('Aborted', 'AbortError'));
        }

        signal?.addEventListener('abort', onAbort, { once: true });
    });
}

/**
 * Executes an async operation with bounded exponential backoff, jitter, and optional timeout.
 * Non-idempotent write operations (POST/PATCH) are never automatically retried unless
 * `idempotent: true` is explicitly passed (e.g., when backed by an idempotency key).
 */
export async function executeWithResilience<T>(
    operation: (signal: AbortSignal) => Promise<T>,
    options: RetryOptions = {},
): Promise<T> {
    const {
        maxRetries = 2,
        baseDelayMs = 300,
        maxDelayMs = 3_000,
        method = 'get',
        idempotent = IDEMPOTENT_METHODS.has(method),
        signal: userSignal,
        timeoutMs = 15_000,
    } = options;

    const allowedRetries = idempotent ? Math.max(0, maxRetries) : 0;

    for (let attempt = 0; attempt <= allowedRetries; attempt += 1) {
        const timeoutSignal = AbortSignal.timeout(timeoutMs);
        const compositeSignal = userSignal
            ? AbortSignal.any([userSignal, timeoutSignal])
            : timeoutSignal;

        try {
            return await operation(compositeSignal);
        } catch (rawError) {
            if (userSignal?.aborted) {
                throw rawError;
            }

            const normalized = normalizeAppError(rawError);
            const isLastAttempt = attempt >= allowedRetries;

            if (!normalized.retryable || isLastAttempt) {
                throw new Error(normalized.message, { cause: rawError });
            }

            const exponential = Math.min(maxDelayMs, baseDelayMs * 2 ** attempt);
            const jitter = Math.round(exponential * (0.75 + Math.random() * 0.5));
            await sleep(jitter, userSignal);
        }
    }

    throw new Error('Retry execution exhausted unexpectedly.');
}
