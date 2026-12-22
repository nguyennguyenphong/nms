import { useMemo } from 'react';

import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleRefugePeriodAdditionalColumns(): DataTableColumn<TempleRefugePeriodRecord>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'slug',
                title: t('templeRefugePeriods.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (record) => record.slug || '-',
            },
            {
                accessor: 'refuge_master',
                title: t('templeRefugePeriods.refugeMaster'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (record) => record.refuge_master || '-',
            },
            {
                accessor: 'location',
                title: t('templeRefugePeriods.location'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (record) => record.location || '-',
            },
            {
                accessor: 'created_by_name',
                title: t('common.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.created_by_name ?? '-',
            },
            {
                accessor: 'updated_by_name',
                title: t('common.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.updated_by_name ?? '-',
            },
        ],
        [t],
    );
}
