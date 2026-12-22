import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

import type { TempleWebAnnouncementFilters } from '@/features/admin/temple-web-announcements/types';

export function useTempleWebAnnouncement(
    indexUrl: string,
    filters: TempleWebAnnouncementFilters,
) {
    return useResourceFilters({
        indexUrl,
        filters,
    });
}
