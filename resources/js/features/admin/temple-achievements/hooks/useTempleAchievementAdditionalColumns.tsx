import { useMemo } from 'react';

import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleAchievementAdditionalColumns(): DataTableColumn<TempleAchievementItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'slug',
                title: t('templeAchievements.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (record) => record.slug || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('templeAchievements.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name ?? '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('templeAchievements.updatedBy'),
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
