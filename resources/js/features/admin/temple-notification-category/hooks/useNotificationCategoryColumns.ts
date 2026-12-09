import { useMemo } from 'react';

import type { NotificationCategory } from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseNotificationCategoryColumnsProps {
    rowOffset?: number;
}

export default function useNotificationCategoryColumns({
    rowOffset = 0,
}: UseNotificationCategoryColumnsProps = {}): DataTableColumn<NotificationCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNotificationCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'notification_category_name',
                title: t('templeNotificationCategory.templeNotificationCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.notification_category_name,
            },
        ],
        [t, rowOffset],
    );
}
