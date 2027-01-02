import { beforeEach, describe, expect, it, vi } from 'vitest';

import {
    clearUserScopedStorage,
    getSafeStorageItem,
    setSafeStorageItem,
} from '@/shared/storage/safeStorage';

describe('safeStorage lifecycle, versioning, TTL, and user scope isolation', () => {
    beforeEach(() => {
        window.localStorage.clear();
        window.sessionStorage.clear();
        vi.restoreAllMocks();
    });

    it('stores and retrieves values matching schema version and user scope', () => {
        setSafeStorageItem('table-prefs', { columns: ['title'] }, {
            version: 2,
            scope: 'admin-1',
        });

        expect(
            getSafeStorageItem('table-prefs', { version: 2, scope: 'admin-1' }),
        ).toEqual({ columns: ['title'] });

        // Different user scope cannot read admin-1 data
        expect(
            getSafeStorageItem('table-prefs', { version: 2, scope: 'admin-2' }),
        ).toBeNull();

        // Version bump invalidates stale schema
        expect(
            getSafeStorageItem('table-prefs', { version: 3, scope: 'admin-1' }),
        ).toBeNull();
    });

    it('expires items once TTL elapses and cleans up scoped keys on logout', () => {
        const nowSpy = vi.spyOn(Date, 'now').mockReturnValue(1_000);

        setSafeStorageItem('draft-filter', 'active', {
            ttlMs: 500,
            scope: 'user-7',
        });
        setSafeStorageItem('global-theme', 'light');

        nowSpy.mockReturnValue(1_600);
        expect(
            getSafeStorageItem('draft-filter', { scope: 'user-7' }),
        ).toBeNull();

        setSafeStorageItem('persisted-pref', true, { scope: 'user-7' });
        clearUserScopedStorage('user-7');

        expect(
            getSafeStorageItem('persisted-pref', { scope: 'user-7' }),
        ).toBeNull();
        expect(getSafeStorageItem('global-theme')).toBe('light');
    });
});
