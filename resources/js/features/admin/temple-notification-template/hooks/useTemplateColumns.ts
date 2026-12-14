import { useMemo } from 'react';

import type { TempleNotificationTemplate } from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseTemplateColumnsProps {
    rowOffset?: number;
}

export default function useTemplateColumns({
    rowOffset = 0,
}: UseTemplateColumnsProps = {}): DataTableColumn<TempleNotificationTemplate>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNotificationTemplate.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_template, index) => rowOffset + index + 1,
            },
            {
                accessor: 'name',
                title: t('templeNotificationTemplate.name'),
                sortable: true,
                toggleable: false,
                render: (template) => template.name,
            },
        ],
        [t, rowOffset],
    );
}
