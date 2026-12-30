import { act, renderHook } from '@testing-library/react';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

const routerGetMock = vi.hoisted(() => vi.fn());

vi.mock('@inertiajs/react', () => ({
    router: {
        get: routerGetMock,
    },
}));

import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

describe('useResourceFilters URL synchronization, debounce, and cancellation', () => {
    beforeEach(() => {
        vi.useFakeTimers();
        routerGetMock.mockReset();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('debounces live search updates and cancels superseded in-flight requests', () => {
        const cancelFirstVisit = vi.fn();
        routerGetMock.mockImplementationOnce((_url, _query, options) => {
            options?.onCancelToken?.({ cancel: cancelFirstVisit });
            options?.onStart?.();
        });

        const { result } = renderHook(() =>
            useResourceFilters({
                indexUrl: '/admin/temple-news',
                filters: {
                    search: null,
                    sortBy: 'updatedAt',
                    sortDir: 'desc',
                    perPage: 10,
                    page: 1,
                },
                debounceMs: 300,
            }),
        );

        act(() => {
            result.current.setSearch('Vu');
        });
        act(() => {
            vi.advanceTimersByTime(150);
            result.current.setSearch('Vu Lan');
        });

        // First typing burst should be debounced away before 300ms
        expect(routerGetMock).not.toHaveBeenCalled();

        act(() => {
            vi.advanceTimersByTime(300);
        });

        expect(routerGetMock).toHaveBeenCalledTimes(1);
        expect(routerGetMock).toHaveBeenCalledWith(
            '/admin/temple-news',
            expect.objectContaining({
                search: 'Vu Lan',
                sortBy: 'updatedAt',
                sortDir: 'desc',
                perPage: 10,
            }),
            expect.objectContaining({
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }),
        );

        // Changing sort while first request is still in-flight cancels the first visit
        act(() => {
            result.current.handleSortChange('title', 'asc');
        });
        expect(cancelFirstVisit).toHaveBeenCalledTimes(1);
    });

    it('syncs search state on browser history navigation and tracks extraFilters', () => {
        const { result, rerender } = renderHook(
            ({ search, status }: { search: string | null; status: string }) =>
                useResourceFilters({
                    indexUrl: '/admin/activity-log',
                    filters: {
                        search,
                        sortBy: 'createdAt',
                        sortDir: 'desc',
                        perPage: 10,
                        status,
                    },
                    defaultSortBy: 'createdAt',
                    extraFilterDefaults: { status: '' },
                }),
            {
                initialProps: { search: null as string | null, status: '' },
            },
        );

        expect(result.current.hasActiveFilters).toBe(false);

        rerender({ search: 'admin', status: 'failed' });
        expect(result.current.search).toBe('admin');
        expect(result.current.hasActiveFilters).toBe(true);

        act(() => {
            result.current.handleResetFilters();
        });
        expect(result.current.search).toBe('');
        expect(routerGetMock).toHaveBeenLastCalledWith(
            '/admin/activity-log',
            {
                sortBy: 'createdAt',
                sortDir: 'desc',
                perPage: 10,
            },
            expect.any(Object),
        );
    });
});
