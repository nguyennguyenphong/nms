import { useMemo } from 'react';

import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function usePagesAdditionalColumns(): DataTableColumn<PageItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'meta_title',
                title: t('pages.table.metaTitle'),
                toggleable: true,
                defaultToggle: false,
                width: 220,
                render: (record) => record.meta_title || '—',
            },
            {
                accessor: 'created_at',
                title: t('pages.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('pages.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('pages.table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.updated_at || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('pages.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
        ],
        [t],
    );
}
