import { useCategoryIndex } from '@/features/admin/shared/category/useCategoryIndex';
import {
    DEFAULT_SORT_BY,
    isColumnAccessor,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/temple-notification-category/constants';
import type { NotificationCategoryFilters } from '@/features/admin/temple-notification-category/types';

interface UseTempleNotificationCategoryProps {
    filters: NotificationCategoryFilters;
    indexUrl: string;
    currentPage: number;
}

export default function useTempleNotificationCategory({
    filters,
    indexUrl,
    currentPage,
}: UseTempleNotificationCategoryProps) {
    return useCategoryIndex({
        filters,
        indexUrl,
        currentPage,
        defaultSortBy: DEFAULT_SORT_BY,
        sortAccessorToQuery: SORT_ACCESSOR_TO_QUERY,
        isColumnAccessor,
    });
}
