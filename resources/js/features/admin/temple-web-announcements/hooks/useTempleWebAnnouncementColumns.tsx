import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleWebAnnouncementColumns(
    page = 1,
    perPage = 10,
): DataTableColumn<TempleWebAnnouncementItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<TempleWebAnnouncementItem>[]>(
        () => [
            {
                accessor: 'index',
                title: t('table.index'),
                sortable: false,
                toggleable: false,
                width: 64,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'title',
                title: t('templeWebAnnouncements.title'),
                sortable: true,
                toggleable: false,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.title}
                    </Link>
                ),
            },
        ],
        [page, perPage, t],
    );
}
