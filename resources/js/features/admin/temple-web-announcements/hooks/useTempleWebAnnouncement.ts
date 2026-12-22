import { router } from '@inertiajs/react';

import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

import type { TempleWebAnnouncementFilters } from '@/features/admin/temple-web-announcements/types';

export function useTempleWebAnnouncement(
    indexUrl: string,
    filters: TempleWebAnnouncementFilters,
) {
    const base = useResourceFilters({
        indexUrl,
        filters,
    });

    const setFilterValue = (
        key: 'status' | 'audienceType' | 'announcementType',
        value: string,
    ) => {
        const query: Record<string, string | number> = {
            sortBy: filters.sortBy ?? 'updatedAt',
            sortDir: filters.sortDir ?? 'desc',
            perPage: filters.perPage ?? 10,
            page: 1,
        };
        if (filters.search) query.search = filters.search;
        if (filters.status) query.status = filters.status;
        if (filters.audienceType) query.audienceType = filters.audienceType;
        if (filters.announcementType) {
            query.announcementType = filters.announcementType;
        }
        if (value) {
            query[key] = value;
        } else {
            delete query[key];
        }

        router.get(indexUrl, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const hasActiveFilters = Boolean(
        base.hasActiveFilters ||
            filters.status ||
            filters.audienceType ||
            filters.announcementType,
    );

    return {
        ...base,
        hasActiveFilters,
        setFilterValue,
    };
}
