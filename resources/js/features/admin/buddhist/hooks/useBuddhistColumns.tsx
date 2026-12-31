import { Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { BuddhistItem } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

export function useBuddhistColumns(): DataTableColumn<BuddhistItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'full_name',
                title: t('buddhist.table.fullName'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <Stack gap={2} miw={0}>
                        <AppText fw={600} size="sm" truncate>
                            {row.full_name}
                        </AppText>
                        {row.dharma_name && (
                            <AppText size="xs" c="dimmed" truncate>
                                {row.dharma_name}
                            </AppText>
                        )}
                    </Stack>
                ),
            },
        ],
        [t],
    );
}
