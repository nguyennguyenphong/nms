import { router } from '@inertiajs/react';
import { useState } from 'react';

import type {
    TemplateFilters,
    TemplateSortBy,
    TemplateSortDirection,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';

interface UseTempleNotificationTemplateProps {
    filters: TemplateFilters;
    indexUrl: string;
    currentPage: number;
}

const sortableColumns = new Set<string>([
    'id',
    'name',
    'slug',
    'channel',
    'isActive',
    'createdAt',
    'updatedAt',
]);

function isSortableColumn(value: string): value is TemplateSortBy {
    return sortableColumns.has(value);
}

export default function useTempleNotificationTemplate({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNotificationTemplateProps) {
    const [prevFilters, setPrevFilters] = useState({
        search: filters.search,
        channel: filters.channel,
        isActive: filters.isActive,
    });
    const [search, setSearch] = useState(filters.search ?? '');
    const [channel, setChannel] = useState(filters.channel ?? '');
    const [isActive, setIsActive] = useState(filters.isActive ?? '');
    const [fetching, setFetching] = useState(false);

    if (
        prevFilters.search !== filters.search ||
        prevFilters.channel !== filters.channel ||
        prevFilters.isActive !== filters.isActive
    ) {
        setPrevFilters({
            search: filters.search,
            channel: filters.channel,
            isActive: filters.isActive,
        });
        setSearch(filters.search ?? '');
        setChannel(filters.channel ?? '');
        setIsActive(filters.isActive ?? '');
    }

    function visitIndex(
        overrides: Partial<{
            search: string | null;
            channel: string | null;
            isActive: string | null;
            sortBy: TemplateSortBy;
            sortDir: TemplateSortDirection;
            perPage: number;
            page: number;
        }> = {},
    ) {
        const nextSearch = overrides.search !== undefined ? overrides.search : search.trim() || null;
        const nextChannel = overrides.channel !== undefined ? overrides.channel : channel || null;
        const nextIsActive =
            overrides.isActive !== undefined ? overrides.isActive : isActive || null;
        const nextSortBy = overrides.sortBy ?? filters.sortBy;
        const nextSortDir = overrides.sortDir ?? filters.sortDir;
        const nextPerPage = overrides.perPage ?? filters.perPage;
        const nextPage = overrides.page ?? currentPage;

        const query: Record<string, string | number> = {
            sortBy: nextSortBy,
            sortDir: nextSortDir,
            perPage: nextPerPage,
            page: nextPage,
        };

        if (nextSearch) {
            query.search = nextSearch;
        }

        if (nextChannel) {
            query.channel = nextChannel;
        }

        if (nextIsActive !== null && nextIsActive !== '') {
            query.isActive = nextIsActive;
        }

        setFetching(true);
        router.get(indexUrl, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => setFetching(false),
        });
    }

    function searchTemplates() {
        visitIndex({ page: 1 });
    }

    function changeChannel(nextValue: string | null) {
        const normalized = nextValue ?? '';
        setChannel(normalized);
        visitIndex({ channel: normalized || null, page: 1 });
    }

    function changeIsActive(nextValue: string | null) {
        const normalized = nextValue ?? '';
        setIsActive(normalized);
        visitIndex({ isActive: normalized || null, page: 1 });
    }

    function resetFilters() {
        setSearch('');
        setChannel('');
        setIsActive('');
        visitIndex({
            search: null,
            channel: null,
            isActive: null,
            sortBy: 'updatedAt',
            sortDir: 'desc',
            page: 1,
        });
    }

    function changeSort(sortBy: string, sortDir: TemplateSortDirection) {
        if (!isSortableColumn(sortBy)) {
            return;
        }

        visitIndex({ sortBy, sortDir, page: 1 });
    }

    function changeRecordsPerPage(perPage: number) {
        visitIndex({ perPage, page: 1 });
    }

    function changePage(page: number) {
        visitIndex({ page });
    }

    function navigateToDetail(template: TempleNotificationTemplate) {
        router.visit(template.detail_url);
    }

    function navigateToDelete(template: TempleNotificationTemplate) {
        router.visit(template.delete_confirmation_url);
    }

    const hasActiveFilters = Boolean(
        filters.search || filters.channel || (filters.isActive !== null && filters.isActive !== ''),
    );

    return {
        search,
        setSearch,
        channel,
        isActive,
        fetching,
        hasActiveFilters,
        searchTemplates,
        changeChannel,
        changeIsActive,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
        visitIndex,
    };
}
