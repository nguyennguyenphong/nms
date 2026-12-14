import { useMemo } from 'react';

import type { TempleNotificationLog } from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseLogColumnsProps {
    rowOffset?: number;
}

export default function useLogColumns({
    rowOffset = 0,
}: UseLogColumnsProps = {}): DataTableColumn<TempleNotificationLog>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNotificationLog.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_log, index) => rowOffset + index + 1,
            },
            {
                accessor: 'recipient_email',
                title: t('templeNotificationLog.recipientEmail'),
                sortable: false,
                toggleable: false,
                render: (log) => log.recipient_email || log.recipient_phone || '—',
            },
        ],
        [t, rowOffset],
    );
}
