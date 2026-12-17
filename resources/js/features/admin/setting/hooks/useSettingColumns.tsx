import { Badge, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { SettingItem } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseSettingColumnsOptions {
    page: number;
    perPage: number;
}

export function useSettingColumns({
    page,
    perPage,
}: UseSettingColumnsOptions): DataTableColumn<SettingItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('setting.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'key_name',
                title: t('setting.table.keyName'),
                sortable: true,
                render: (record) => (
                    <Text fw={500} size="sm">
                        {record.key_name}
                    </Text>
                ),
            },
            {
                accessor: 'group_name',
                title: t('setting.table.groupName'),
                sortable: true,
                width: 140,
                render: (record) => (
                    <Badge variant="light" color="blue" size="sm">
                        {record.group_name}
                    </Badge>
                ),
            },
            {
                accessor: 'type',
                title: t('setting.table.type'),
                sortable: true,
                width: 115,
                render: (record) => (
                    <Badge variant="outline" color="teal" size="sm">
                        {record.type}
                    </Badge>
                ),
            },
            {
                accessor: 'display_value',
                title: t('setting.table.value'),
                width: 220,
                render: (record) => (
                    <Text size="sm" lineClamp={1} c={record.is_encrypted ? 'dimmed' : undefined}>
                        {record.display_value || '—'}
                    </Text>
                ),
            },
            {
                accessor: 'is_encrypted',
                title: t('setting.table.isEncrypted'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_encrypted ? 'orange' : 'gray'}
                        size="sm"
                    >
                        {record.is_encrypted
                            ? t('setting.encryptedBadge')
                            : t('setting.stats.plain')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
