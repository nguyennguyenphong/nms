import type { EventCategory } from '@/features/admin/temple-event-category/types';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { useTranslation } from '@/shared/i18n';

export default function useEventCategoryColumns(): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'index',
            title: t('templeEventCategory.index'),
            sortable: true,
            toggleable: false,
            render: (_category, index) => index + 1,
        },
        {
            accessor: 'event_category_name',
            title: t('templeEventCategory.templeEventCategoryName'),
            sortable: true,
            toggleable: false,
            render: (category) => category.event_category_name,
        },
    ];
}
