import { useMemo } from 'react';

import type { NotificationCategory } from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useNotificationCategoryColumns(): DataTableColumn<NotificationCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'notification_category_name',
                title: t(
                    'templeNotificationCategory.templeNotificationCategoryName',
                ),
                sortable: true,
                toggleable: false,
                render: (category) => category.notification_category_name,
            },
        ],
        [t],
    );
}
