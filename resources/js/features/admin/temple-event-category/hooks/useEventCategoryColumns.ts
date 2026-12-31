import { useMemo } from 'react';

import type { EventCategory } from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useEventCategoryColumns(): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'event_category_name',
                title: t('templeEventCategory.templeEventCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.event_category_name,
            },
        ],
        [t],
    );
}
