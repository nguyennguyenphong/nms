import { router } from '@inertiajs/react';
import { useCallback, useState } from 'react';

import {
    buildDharmaVoiceActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/dharma-voice/constants';
import type {
    DharmaVoice,
    DharmaVoiceFilters,
    DharmaVoiceSortBy,
    DharmaVoiceSortDirection,
} from '@/features/admin/dharma-voice/types';

interface UseDharmaVoiceProps {
    filters: DharmaVoiceFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useDharmaVoice({
    filters,
    indexUrl,
    currentPage,
}: UseDharmaVoiceProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        categoryId: filters.categoryId,
        type: filters.type,
        status: filters.status,
        perPage: filters.perPage,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [categoryId, setCategoryId] = useState(filters.categoryId ?? '');
    const [type, setType] = useState(filters.type ?? '');
    const [status, setStatus] = useState(filters.status ?? '');
    const [perPage, setPerPage] = useState(String(filters.perPage));
    const [fetching, setFetching] = useState(false);

    if (
        prevFilters.search !== filters.search ||
        prevFilters.categoryId !== filters.categoryId ||
        prevFilters.type !== filters.type ||
        prevFilters.status !== filters.status ||
        prevFilters.perPage !== filters.perPage
    ) {
        setPrevFilters({
            search: filters.search,
            categoryId: filters.categoryId,
            type: filters.type,
            status: filters.status,
            perPage: filters.perPage,
        });
        setSearch(filters.search ?? '');
        setCategoryId(filters.categoryId ?? '');
        setType(filters.type ?? '');
        setStatus(filters.status ?? '');
        setPerPage(String(filters.perPage));
    }

    const visitIndex = useCallback(
        (
            overrides: Partial<{
                search: string;
                categoryId: string;
                type: string;
                status: string;
                sortBy: DharmaVoiceSortBy;
                sortDir: DharmaVoiceSortDirection;
                perPage: number;
                page: number;
            }> = {},
            replace = false,
        ) => {
            router.get(
                indexUrl,
                {
                    search: overrides.search ?? search,
                    categoryId: overrides.categoryId ?? categoryId,
                    type: overrides.type ?? type,
                    status: overrides.status ?? status,
                    sortBy: overrides.sortBy ?? filters.sortBy,
                    sortDir: overrides.sortDir ?? filters.sortDir,
                    perPage: overrides.perPage ?? Number(perPage),
                    page: overrides.page ?? currentPage,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace,
                    onStart: () => setFetching(true),
                    onFinish: () => setFetching(false),
                },
            );
        },
        [
            indexUrl,
            search,
            categoryId,
            type,
            status,
            filters.sortBy,
            filters.sortDir,
            perPage,
            currentPage,
        ],
    );

    const searchVoices = useCallback(() => {
        visitIndex({ search, page: 1 }, true);
    }, [visitIndex, search]);

    const changeCategory = useCallback(
        (value: string) => {
            setCategoryId(value);
            visitIndex({ categoryId: value, page: 1 });
        },
        [visitIndex],
    );

    const changeType = useCallback(
        (value: string) => {
            setType(value);
            visitIndex({ type: value, page: 1 });
        },
        [visitIndex],
    );

    const changeStatus = useCallback(
        (value: string) => {
            setStatus(value);
            visitIndex({ status: value, page: 1 });
        },
        [visitIndex],
    );

    const resetFilters = useCallback(() => {
        setSearch('');
        setCategoryId('');
        setType('');
        setStatus('');
        setPerPage(String(DEFAULT_PER_PAGE));
        visitIndex(
            {
                search: '',
                categoryId: '',
                type: '',
                status: '',
                sortBy: DEFAULT_SORT_BY,
                sortDir: DEFAULT_SORT_DIR,
                perPage: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }, [visitIndex]);

    const changeSort = useCallback(
        (accessor: string, direction: DharmaVoiceSortDirection) => {
            if (!isColumnAccessor(accessor)) {
                return;
            }

            visitIndex({
                sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
                sortDir: direction,
                page: 1,
            });
        },
        [visitIndex],
    );

    const changePage = useCallback(
        (page: number) => {
            visitIndex({ page });
        },
        [visitIndex],
    );

    const changeRecordsPerPage = useCallback(
        (value: number) => {
            setPerPage(String(value));
            visitIndex({ perPage: value, page: 1 });
        },
        [visitIndex],
    );

    const navigateToDetail = useCallback(
        (voice: DharmaVoice) => {
            const { detailUrl } = buildDharmaVoiceActionUrls(indexUrl, voice.id);
            router.visit(detailUrl);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (voice: DharmaVoice) => {
            const { deleteConfirmationUrl } = buildDharmaVoiceActionUrls(indexUrl, voice.id);
            router.visit(deleteConfirmationUrl);
        },
        [indexUrl],
    );

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        Boolean(categoryId || filters.categoryId) ||
        Boolean(type || filters.type) ||
        Boolean(status || filters.status) ||
        filters.sortBy !== DEFAULT_SORT_BY ||
        filters.sortDir !== DEFAULT_SORT_DIR ||
        Number(perPage) !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        categoryId,
        type,
        status,
        perPage,
        fetching,
        hasActiveFilters,
        searchVoices,
        changeCategory,
        changeType,
        changeStatus,
        resetFilters,
        changeSort,
        changePage,
        changeRecordsPerPage,
        navigateToDetail,
        navigateToDelete,
    };
}
