import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { TempleTagItem } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleTagColumns(): DataTableColumn<TempleTagItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'name',
                title: t('templeTags.name'),
                sortable: true,
                toggleable: false,
                width: 220,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.name}
                    </Link>
                ),
            },
            {
                accessor: 'slug',
                title: t('templeTags.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 220,
                render: (record) => record.slug || '—',
            },
            {
                accessor: 'usage_count',
                title: t('templeTags.usageCount'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 140,
                textAlign: 'center',
                render: (record) => (
                    <AppBadge
                        variant="light"
                        color={record.usage_count > 0 ? 'blue' : 'gray'}
                    >
                        {record.usage_count}
                    </AppBadge>
                ),
            },
        ],
        [t],
    );
}
