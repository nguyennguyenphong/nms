import { useMemo } from 'react';

import type { EmailSubscriberItem } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

export function useEmailSubscriberColumns(): DataTableColumn<EmailSubscriberItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'email',
                title: t('emailSubscriber.table.email'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <AppText fw={600} size="sm" truncate>
                        {row.email}
                    </AppText>
                ),
            },
            {
                accessor: 'name',
                title: t('emailSubscriber.table.name'),
                sortable: true,
                toggleable: false,
                render: (row) => row.name || '—',
            },
        ],
        [t],
    );
}
