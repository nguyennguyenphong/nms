import { Link } from '@inertiajs/react';
import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { TempleHeroItem } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';

export default function useHeroColumns(): DataTableColumn<TempleHeroItem>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'title',
            title: t('templeHeroes.title'),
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
                    {String(record.title ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'is_active',
            title: t('templeHeroes.status'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge
                    color={record.is_active ? 'green' : 'gray'}
                    variant="light"
                >
                    {record.is_active
                        ? t('templeHeroes.statusActive')
                        : t('templeHeroes.statusInactive')}
                </Badge>
            ),
        },
    ];
}
