import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import type {
    TempleNewsFilters,
    TempleNewsSortBy,
    TempleNewsSortDirection,
} from '@/features/admin/temple-news/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface UseTempleNewsProps {
    filters: TempleNewsFilters;
    indexUrl: string;
    currentPage: number;
}

export const TEMPLE_NEWS_QUERY_TO_ACCESSOR: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    priority_level: 'priority_level',
    priorityLevel: 'priority_level',
    view_count: 'view_count',
    viewCount: 'view_count',
    published_at: 'published_at',
    publishedAt: 'published_at',
    category_id: 'category_id',
    categoryId: 'category_id',
    created_at: 'created_at',
    createdAt: 'created_at',
    updated_at: 'updated_at',
    updatedAt: 'updated_at',
};

export const TEMPLE_NEWS_ACCESSOR_TO_QUERY: Record<string, TempleNewsSortBy> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    priority_level: 'priority_level',
    view_count: 'view_count',
    published_at: 'published_at',
    created_at: 'created_at',
    updated_at: 'updated_at',
};

export default function useTempleNews({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNewsProps) {
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: 'updated_at',
        defaultSortDir: 'desc',
        defaultPerPage: 10,
        debounceMs: 300,
    });

    const changeSort = useCallback(
        (sortBy: string, direction: TempleNewsSortDirection) => {
            const mapped = TEMPLE_NEWS_ACCESSOR_TO_QUERY[sortBy];
            if (!mapped) {
                return;
            }
            resourceFilters.handleSortChange(mapped, direction);
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback(
        (news: { id: number }) => {
            router.visit(`${indexUrl.replace(/\/+$/, '')}/${news.id}`);
        },
        [indexUrl],
    );

    const navigateToDelete = useCallback(
        (news: { id: number }) => {
            router.visit(`${indexUrl.replace(/\/+$/, '')}/${news.id}/delete`);
        },
        [indexUrl],
    );

    return {
        ...resourceFilters,
        perPage: String(filters.perPage ?? 10),
        searchNews: resourceFilters.handleSearchSubmit,
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        visitIndex: resourceFilters.visit,
        navigateToDetail,
        navigateToDelete,
    };
}
