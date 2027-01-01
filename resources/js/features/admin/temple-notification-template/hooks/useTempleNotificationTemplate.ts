import { router } from '@inertiajs/react';
import { useCallback } from 'react';

import type {
    TemplateFilters,
    TemplateSortBy,
    TemplateSortDirection,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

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
    const resourceFilters = useResourceFilters({
        indexUrl,
        filters: {
            ...filters,
            page: filters.page ?? currentPage,
        },
        defaultSortBy: 'updatedAt',
        defaultSortDir: 'desc',
        defaultPerPage: 10,
        debounceMs: 300,
        extraFilterDefaults: {
            channel: null as string | null,
            isActive: null as string | null,
        },
    });

    const changeSort = useCallback(
        (sortBy: string, sortDir: TemplateSortDirection) => {
            if (!isSortableColumn(sortBy)) {
                return;
            }
            resourceFilters.handleSortChange(sortBy, sortDir);
        },
        [resourceFilters],
    );

    const navigateToDetail = useCallback(
        (template: TempleNotificationTemplate) => {
            router.visit(template.detail_url);
        },
        [],
    );

    const navigateToDelete = useCallback(
        (template: TempleNotificationTemplate) => {
            router.visit(template.delete_confirmation_url);
        },
        [],
    );

    return {
        ...resourceFilters,
        channel: filters.channel ?? '',
        isActive: filters.isActive ?? '',
        searchTemplates: resourceFilters.handleSearchSubmit,
        changeChannel: (nextValue: string | null) =>
            resourceFilters.setExtraFilter('channel', nextValue || null),
        changeIsActive: (nextValue: string | null) =>
            resourceFilters.setExtraFilter(
                'isActive',
                nextValue !== null && nextValue !== '' ? nextValue : null,
            ),
        resetFilters: resourceFilters.handleResetFilters,
        changeSort,
        changeRecordsPerPage: resourceFilters.handleRecordsPerPageChange,
        changePage: resourceFilters.handlePageChange,
        navigateToDetail,
        navigateToDelete,
        visitIndex: resourceFilters.visit,
    };
}
