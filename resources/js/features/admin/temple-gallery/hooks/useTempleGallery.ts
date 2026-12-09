import { router } from '@inertiajs/react';
import { useState } from 'react';

import {
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    isColumnAccessor,
} from '@/features/admin/temple-gallery/constants';
import type {
    TempleGalleryFilters,
    TempleGallerySortBy,
    TempleGallerySortDirection,
} from '@/features/admin/temple-gallery/types';

interface UseTempleGalleryProps {
    filters: TempleGalleryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleGallery({
    filters,
    indexUrl,
    currentPage,
}: UseTempleGalleryProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        perPage: filters.per_page,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [perPage, setPerPage] = useState(String(filters.per_page));
    const [fetching, setFetching] = useState(false);

    if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.per_page) {
        setPrevFilters({
            search: filters.search,
            perPage: filters.per_page,
        });
        setSearch(filters.search ?? '');
        setPerPage(String(filters.per_page));
    }

    function visitIndex(
        overrides: Partial<{
            search: string;
            sort_by: TempleGallerySortBy;
            sort_dir: TempleGallerySortDirection;
            per_page: number;
            page: number;
        }> = {},
        replace = false,
    ) {
        router.get(
            indexUrl,
            {
                search,
                sort_by: filters.sort_by,
                sort_dir: filters.sort_dir,
                per_page: Number(perPage),
                page: currentPage,
                ...overrides,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace,
                onStart: () => setFetching(true),
                onFinish: () => setFetching(false),
            },
        );
    }

    function searchGalleries() {
        visitIndex({ search, page: 1 }, true);
    }

    function resetFilters() {
        setSearch('');
        setPerPage(String(DEFAULT_PER_PAGE));
        visitIndex(
            {
                search: '',
                sort_by: DEFAULT_SORT_BY,
                sort_dir: DEFAULT_SORT_DIR,
                per_page: DEFAULT_PER_PAGE,
                page: 1,
            },
            true,
        );
    }

    function changeSort(sortBy: string, direction: TempleGallerySortDirection) {
        if (!isColumnAccessor(sortBy)) {
            return;
        }
        visitIndex({
            sort_by: sortBy,
            sort_dir: direction,
            page: 1,
        });
    }

    function changePage(page: number) {
        visitIndex({ page });
    }

    function changeRecordsPerPage(value: number) {
        setPerPage(String(value));
        visitIndex({ per_page: value, page: 1 });
    }

    function navigateToDetail(gallery: { detail_url: string }) {
        router.visit(gallery.detail_url);
    }

    function navigateToDelete(gallery: { delete_confirmation_url: string }) {
        router.visit(gallery.delete_confirmation_url);
    }

    const hasActiveFilters =
        Boolean(search.trim() || filters.search?.trim()) ||
        filters.sort_by !== DEFAULT_SORT_BY ||
        filters.sort_dir !== DEFAULT_SORT_DIR ||
        Number(perPage) !== DEFAULT_PER_PAGE;

    return {
        search,
        setSearch,
        perPage,
        fetching,
        hasActiveFilters,
        searchGalleries,
        resetFilters,
        changeSort,
        changePage,
        changeRecordsPerPage,
        navigateToDetail,
        navigateToDelete,
    };
}
