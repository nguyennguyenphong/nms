import type { TempleWebAnnouncementFilters } from '@/features/admin/temple-web-announcements/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

export function useTempleWebAnnouncement(
    indexUrl: string,
    filters: TempleWebAnnouncementFilters,
) {
    return useResourceFilters({
        indexUrl,
        filters,
        debounceMs: 300,
    });
}
