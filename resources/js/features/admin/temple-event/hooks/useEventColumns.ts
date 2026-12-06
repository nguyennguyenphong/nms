import type { TempleEvent } from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n/useTranslation';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useEventColumns(): DataTableColumn<TempleEvent>[] {
    const { t } = useTranslation();
    return [
        {
            accessor: 'index',
            title: t("templeEvent.index"),
            sortable: false,
            toggleable: false,
            render: (_event, index) => index + 1,
        },
        {
            accessor: 'title',
            title: t("templeEvent.eventName"),
            sortable: true,
            toggleable: false,
            render: (event) => event.title,
        },
    ];
}
