import { Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { EmailSubscriberItem } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

interface UseEmailSubscriberColumnsOptions {
    page: number;
    perPage: number;
}

export function useEmailSubscriberColumns({
    page,
    perPage,
}: UseEmailSubscriberColumnsOptions): DataTableColumn<EmailSubscriberItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('emailSubscriber.table.index'),
                width: 68,
                textAlign: 'center',
                toggleable: false,
                render: (_row, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'email',
                title: t('emailSubscriber.table.email'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <Stack gap={2} miw={0}>
                        <AppText fw={600} size="sm" truncate>
                            {row.email}
                        </AppText>
                        {row.name && (
                            <AppText size="xs" c="dimmed" truncate>
                                {row.name}
                            </AppText>
                        )}
                    </Stack>
                ),
            },
        ],
        [page, perPage, t],
    );
}
