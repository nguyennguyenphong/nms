import { Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { BuddhistItem } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

interface UseBuddhistColumnsOptions {
    page: number;
    perPage: number;
}

export function useBuddhistColumns({
    page,
    perPage,
}: UseBuddhistColumnsOptions): DataTableColumn<BuddhistItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('buddhist.table.index'),
                width: 68,
                textAlign: 'center',
                toggleable: false,
                render: (_row, index) => (page - 1) * perPage + index + 1,
            },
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
        [page, perPage, t],
    );
}
