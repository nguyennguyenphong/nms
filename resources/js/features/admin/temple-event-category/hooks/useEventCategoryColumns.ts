import { useMemo } from 'react';

import type { EventCategory } from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseEventCategoryColumnsProps {
    rowOffset?: number;
}

export default function useEventCategoryColumns({
    rowOffset = 0,
}: UseEventCategoryColumnsProps = {}): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeEventCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'event_category_name',
                title: t('templeEventCategory.templeEventCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.event_category_name,
            },
        ],
        [t, rowOffset],
    );
}
