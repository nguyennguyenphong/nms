export type HttpMethod = 'get' | 'post' | 'put' | 'patch' | 'delete';

export type NormalizedErrorKind =
    | 'validation'
    | 'authentication'
    | 'authorization'
    | 'not_found'
    | 'conflict'
    | 'rate_limit'
    | 'network'
    | 'timeout'
    | 'business'
    | 'server'
    | 'unknown';

export interface NormalizedAppError {
    readonly kind: NormalizedErrorKind;
    readonly message: string;
    readonly status?: number;
    readonly code?: string;
    readonly fieldErrors?: Readonly<Record<string, string>>;
    readonly retryable: boolean;
    readonly cause?: unknown;
}

export type ApiState<T> =
    | { readonly status: 'idle' }
    | { readonly status: 'loading' }
    | { readonly status: 'success'; readonly data: T }
    | { readonly status: 'error'; readonly error: NormalizedAppError };
