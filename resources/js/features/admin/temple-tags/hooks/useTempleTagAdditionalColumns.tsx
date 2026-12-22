import { useMemo } from 'react';

import type { TempleTagItem } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleTagAdditionalColumns(): DataTableColumn<TempleTagItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'created_by_name',
                title: t('templeTags.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name ?? '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('templeTags.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name ?? '—',
            },
        ],
        [t],
    );
}
