import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import type { TempleMenuItem } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';

export function useTempleMenuAdditionalColumns(): DataTableColumn<TempleMenuItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'slug',
                title: t('templeMenus.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => String(record.slug ?? '-'),
            },
            {
                accessor: 'guard_name',
                title: t('templeMenus.guardName'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => (
                    <Badge variant="light">
                        {String(record.guard_name ?? '-')}
                    </Badge>
                ),
            },
            {
                accessor: 'parent_title',
                title: t('templeMenus.parentTitle'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => String(record.parent_title ?? '-'),
            },
            {
                accessor: 'link',
                title: t('templeMenus.link'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => String(record.link ?? '-'),
            },
            {
                accessor: 'display_order',
                title: t('templeMenus.displayOrder'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => String(record.display_order ?? 0),
            },
        ],
        [t],
    );
}
