import { Badge, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UsePageColumnsOptions {
    page: number;
    perPage: number;
}

export function usePagesColumns({
    page,
    perPage,
}: UsePageColumnsOptions): DataTableColumn<PageItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('pages.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'title',
                title: t('pages.table.title'),
                sortable: true,
                render: (record) => (
                    <Text fw={500} size="sm">
                        {record.title}
                    </Text>
                ),
            },
            {
                accessor: 'slug',
                title: t('pages.table.slug'),
                sortable: true,
                width: 240,
                render: (record) => (
                    <Text size="sm" c="dimmed" lineClamp={1}>
                        /{record.slug}
                    </Text>
                ),
            },
            {
                accessor: 'version',
                title: t('pages.table.version'),
                sortable: true,
                width: 110,
                textAlign: 'center',
                render: (record) => (
                    <Badge variant="outline" color="blue" size="sm">
                        {record.version || '1.0'}
                    </Badge>
                ),
            },
            {
                accessor: 'is_system',
                title: t('pages.table.isSystem'),
                sortable: true,
                width: 120,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_system ? 'indigo' : 'gray'}
                        size="sm"
                    >
                        {record.is_system
                            ? t('pages.badges.system')
                            : t('pages.badges.custom')}
                    </Badge>
                ),
            },
            {
                accessor: 'is_active',
                title: t('pages.table.isActive'),
                sortable: true,
                width: 135,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.is_active ? 'teal' : 'gray'}
                        size="sm"
                    >
                        {record.is_active
                            ? t('pages.badges.active')
                            : t('pages.badges.inactive')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
