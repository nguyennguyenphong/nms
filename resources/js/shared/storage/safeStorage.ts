const STORAGE_PREFIX = 'nms:v1:';

interface StorageEnvelope<T> {
    v: number;
    expiresAt: number | null;
    scope: string | null;
    value: T;
}

export interface SafeStorageOptions {
    version?: number;
    ttlMs?: number;
    scope?: string | null;
    session?: boolean;
}

function resolveStorage(session = false): Storage | null {
    if (typeof window === 'undefined') {
        return null;
    }

    try {
        return session ? window.sessionStorage : window.localStorage;
    } catch {
        return null;
    }
}

function buildStorageKey(key: string, scope?: string | null): string {
    return scope
        ? `${STORAGE_PREFIX}u:${scope}:${key}`
        : `${STORAGE_PREFIX}g:${key}`;
}

export function getSafeStorageItem<T>(
    key: string,
    options: SafeStorageOptions = {},
): T | null {
    const storage = resolveStorage(options.session);
    if (!storage) {
        return null;
    }

    const expectedVersion = options.version ?? 1;
    const storageKey = buildStorageKey(key, options.scope);

    try {
        const raw = storage.getItem(storageKey);
        if (!raw) {
            return null;
        }

        const parsed = JSON.parse(raw) as Partial<StorageEnvelope<T>>;
        if (parsed.v !== expectedVersion) {
            storage.removeItem(storageKey);
            return null;
        }

        if (
            typeof parsed.expiresAt === 'number' &&
            Date.now() > parsed.expiresAt
        ) {
            storage.removeItem(storageKey);
            return null;
        }

        if (
            options.scope !== undefined &&
            (parsed.scope ?? null) !== (options.scope ?? null)
        ) {
            return null;
        }

        return (parsed.value as T) ?? null;
    } catch {
        return null;
    }
}

export function setSafeStorageItem<T>(
    key: string,
    value: T,
    options: SafeStorageOptions = {},
): boolean {
    const storage = resolveStorage(options.session);
    if (!storage) {
        return false;
    }

    const envelope: StorageEnvelope<T> = {
        v: options.version ?? 1,
        expiresAt:
            typeof options.ttlMs === 'number' && options.ttlMs > 0
                ? Date.now() + options.ttlMs
                : null,
        scope: options.scope ?? null,
        value,
    };

    try {
        storage.setItem(
            buildStorageKey(key, options.scope),
            JSON.stringify(envelope),
        );
        return true;
    } catch {
        return false;
    }
}

export function removeSafeStorageItem(
    key: string,
    options: Pick<SafeStorageOptions, 'scope' | 'session'> = {},
): void {
    const storage = resolveStorage(options.session);
    if (!storage) {
        return;
    }

    try {
        storage.removeItem(buildStorageKey(key, options.scope));
    } catch {
        // Ignore storage errors
    }
}

export function clearUserScopedStorage(scope?: string | null): void {
    for (const session of [false, true]) {
        const storage = resolveStorage(session);
        if (!storage) {
            continue;
        }

        const prefix = scope
            ? `${STORAGE_PREFIX}u:${scope}:`
            : `${STORAGE_PREFIX}u:`;

        try {
            const keysToRemove: string[] = [];
            for (let i = 0; i < storage.length; i += 1) {
                const currentKey = storage.key(i);
                if (currentKey && currentKey.startsWith(prefix)) {
                    keysToRemove.push(currentKey);
                }
            }
            for (const targetKey of keysToRemove) {
                storage.removeItem(targetKey);
            }
        } catch {
            // Ignore storage errors
        }
    }
}
