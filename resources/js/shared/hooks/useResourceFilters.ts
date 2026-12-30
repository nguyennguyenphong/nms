import { router } from '@inertiajs/react';
import { useCallback, useEffect, useMemo, useRef, useState } from 'react';

import type { SortDirection } from '@/shared/types/common';

export interface BaseResourceFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export type ExtraFilterValue = string | number | boolean | null | undefined;

export interface UseResourceFiltersOptions<
    TExtra extends object = object,
> {
    indexUrl: string;
    filters: BaseResourceFilters & Partial<TExtra>;
    defaultSortBy?: string;
    defaultSortDir?: SortDirection;
    defaultPerPage?: number;
    extraFilterDefaults?: TExtra;
    debounceMs?: number;
    only?: string[];
}

export function useResourceFilters<
    TExtra extends object = object,
>({
    indexUrl,
    filters,
    defaultSortBy = 'updatedAt',
    defaultSortDir = 'desc',
    defaultPerPage = 10,
    extraFilterDefaults,
    debounceMs = 0,
    only,
}: UseResourceFiltersOptions<TExtra>) {
    const incomingSearch = filters.search ?? '';
    const [prevIncomingSearch, setPrevIncomingSearch] = useState(incomingSearch);
    const [search, setSearchState] = useState(incomingSearch);
    const [fetching, setFetching] = useState(false);
    const debounceTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null);
    const activeCancelTokenRef = useRef<{ cancel: () => void } | null>(null);

    // Render-phase sync when browser history Back/Forward updates incoming props
    if (prevIncomingSearch !== incomingSearch) {
        setPrevIncomingSearch(incomingSearch);
        setSearchState(incomingSearch);
    }

    const clearPendingDebounce = useCallback(() => {
        if (debounceTimerRef.current !== null) {
            clearTimeout(debounceTimerRef.current);
            debounceTimerRef.current = null;
        }
    }, []);

    useEffect(() => {
        return () => {
            clearPendingDebounce();
        };
    }, [clearPendingDebounce]);

    const hasActiveExtraFilters = useMemo(() => {
        if (!extraFilterDefaults) {
            return false;
        }
        for (const [key, defaultValue] of Object.entries(
            extraFilterDefaults as Record<string, ExtraFilterValue>,
        )) {
            const currentValue = (filters as Record<string, ExtraFilterValue>)[key];
            const normalizedCurrent =
                currentValue === '' || currentValue === undefined
                    ? null
                    : currentValue;
            const normalizedDefault =
                defaultValue === '' || defaultValue === undefined
                    ? null
                    : defaultValue;
            if (normalizedCurrent !== normalizedDefault) {
                return true;
            }
        }
        return false;
    }, [extraFilterDefaults, filters]);

    const hasActiveFilters = Boolean(
        (filters.search && filters.search.trim() !== '') ||
            (search.trim() !== '' && search.trim() !== incomingSearch.trim()) ||
            (filters.sortBy && filters.sortBy !== defaultSortBy) ||
            (filters.sortDir && filters.sortDir !== defaultSortDir) ||
            (filters.perPage && Number(filters.perPage) !== defaultPerPage) ||
            hasActiveExtraFilters,
    );

    const visit = useCallback(
        (
            next: Partial<BaseResourceFilters> & Partial<TExtra>,
            replace = true,
        ) => {
            clearPendingDebounce();
            activeCancelTokenRef.current?.cancel();

            const mergedSearch =
                next.search !== undefined ? next.search : filters.search;
            const mergedSortBy =
                next.sortBy ?? filters.sortBy ?? defaultSortBy;
            const mergedSortDir =
                next.sortDir ?? filters.sortDir ?? defaultSortDir;
            const mergedPerPage =
                next.perPage ?? filters.perPage ?? defaultPerPage;
            const mergedPage = next.page ?? 1;

            const query: Record<string, string | number | boolean> = {};

            if (typeof mergedSearch === 'string' && mergedSearch.trim() !== '') {
                query.search = mergedSearch.trim();
            }
            if (mergedSortBy) {
                query.sortBy = mergedSortBy;
            }
            if (mergedSortDir) {
                query.sortDir = mergedSortDir;
            }
            if (mergedPerPage) {
                query.perPage = mergedPerPage;
            }
            if (mergedPage > 1) {
                query.page = mergedPage;
            }

            if (extraFilterDefaults) {
                for (const [key, defaultValue] of Object.entries(
                    extraFilterDefaults as Record<string, ExtraFilterValue>,
                )) {
                    const hasOverride = Object.hasOwn(next, key);
                    const rawVal = hasOverride
                        ? (next as Record<string, ExtraFilterValue>)[key]
                        : (filters as Record<string, ExtraFilterValue>)[key] ??
                          defaultValue;

                    if (
                        rawVal !== null &&
                        rawVal !== undefined &&
                        rawVal !== '' &&
                        rawVal !== defaultValue
                    ) {
                        query[key] = rawVal;
                    }
                }
            }

            router.get(indexUrl, query, {
                preserveState: true,
                preserveScroll: true,
                replace,
                ...(only ? { only } : {}),
                onCancelToken: (token) => {
                    activeCancelTokenRef.current = token;
                },
                onStart: () => setFetching(true),
                onFinish: () => {
                    activeCancelTokenRef.current = null;
                    setFetching(false);
                },
            });
        },
        [
            clearPendingDebounce,
            defaultPerPage,
            defaultSortBy,
            defaultSortDir,
            extraFilterDefaults,
            filters,
            indexUrl,
            only,
        ],
    );

    const setSearch = useCallback(
        (nextValue: string) => {
            setSearchState(nextValue);

            if (debounceMs > 0) {
                clearPendingDebounce();
                debounceTimerRef.current = setTimeout(() => {
                    debounceTimerRef.current = null;
                    visit(
                        {
                            search: nextValue.trim() || null,
                            page: 1,
                        } as Partial<BaseResourceFilters> & Partial<TExtra>,
                        true,
                    );
                }, debounceMs);
            }
        },
        [clearPendingDebounce, debounceMs, visit],
    );

    const handleSearchSubmit = useCallback(() => {
        visit(
            {
                search: search.trim() || null,
                page: 1,
            } as Partial<BaseResourceFilters> & Partial<TExtra>,
            true,
        );
    }, [search, visit]);

    const handleResetFilters = useCallback(() => {
        clearPendingDebounce();
        setSearchState('');
        visit(
            {
                ...(extraFilterDefaults ?? ({} as TExtra)),
                search: null,
                sortBy: defaultSortBy,
                sortDir: defaultSortDir,
                perPage: defaultPerPage,
                page: 1,
            },
            true,
        );
    }, [
        clearPendingDebounce,
        defaultPerPage,
        defaultSortBy,
        defaultSortDir,
        extraFilterDefaults,
        visit,
    ]);

    const handleSortChange = useCallback(
        (sortBy: string, sortDir: SortDirection) => {
            visit(
                {
                    sortBy,
                    sortDir,
                    page: 1,
                } as Partial<BaseResourceFilters> & Partial<TExtra>,
                true,
            );
        },
        [visit],
    );

    const handleRecordsPerPageChange = useCallback(
        (perPage: number) => {
            visit(
                {
                    perPage,
                    page: 1,
                } as Partial<BaseResourceFilters> & Partial<TExtra>,
                true,
            );
        },
        [visit],
    );

    const handlePageChange = useCallback(
        (page: number) => {
            visit(
                {
                    page,
                } as Partial<BaseResourceFilters> & Partial<TExtra>,
                false,
            );
        },
        [visit],
    );

    const setExtraFilter = useCallback(
        <K extends keyof TExtra>(key: K, value: TExtra[K]) => {
            visit(
                {
                    [key]: value,
                    page: 1,
                } as unknown as Partial<BaseResourceFilters> & Partial<TExtra>,
                true,
            );
        },
        [visit],
    );

    return {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        visit,
        setExtraFilter,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    };
}
