import { Text } from '@mantine/core';

import type { TempleScripture } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useScriptureColumns(): DataTableColumn<TempleScripture>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'index',
            title: t('templeScripture.index'),
            width: 72,
            textAlign: 'center',
            sortable: false,
            toggleable: false,
            render: (_record, index, rowNumber) => (
                <Text size="sm" c="dimmed" fw={500}>
                    {rowNumber ?? index + 1}
                </Text>
            ),
        },
        {
            accessor: 'title',
            title: t('templeScripture.title'),
            sortable: true,
            toggleable: false,
            render: (record) => (
                <Text size="sm" fw={500}>
                    {record.title}
                </Text>
            ),
        },
    ];
}
