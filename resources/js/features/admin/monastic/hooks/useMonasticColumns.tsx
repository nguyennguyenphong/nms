import { Avatar, Group, Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { MonasticItem } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import AppText from '@/shared/ui/typography/AppText';

function resolveAvatarUrl(path: string | null): string | undefined {
    if (!path) {
        return undefined;
    }

    if (
        path.startsWith('http://') ||
        path.startsWith('https://') ||
        path.startsWith('/')
    ) {
        return path;
    }

    return `/${path}`;
}

export function useMonasticColumns(): DataTableColumn<MonasticItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'dharma_name',
                title: t('monastic.table.dharmaName'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <Group gap="sm" wrap="nowrap">
                        <Avatar
                            src={resolveAvatarUrl(row.avatar)}
                            alt={row.dharma_name}
                            radius="xl"
                            size="md"
                        >
                            {row.dharma_name.slice(0, 2).toUpperCase()}
                        </Avatar>
                        <Stack gap={2} miw={0}>
                            <AppText fw={600} size="sm" truncate>
                                {row.dharma_name}
                            </AppText>
                            {row.full_name && (
                                <AppText size="xs" c="dimmed" truncate>
                                    {row.full_name}
                                </AppText>
                            )}
                        </Stack>
                    </Group>
                ),
            },
            {
                accessor: 'gender',
                title: t('monastic.table.gender'),
                sortable: true,
                width: 100,
                render: (row) => row.gender_label,
            },
            {
                accessor: 'is_current',
                title: t('monastic.table.residenceStatus'),
                sortable: true,
                width: 120,
                render: (row) => (
                    <StatusBadge
                        status={row.is_current ? 'active' : 'inactive'}
                        labels={{
                            active: t('monastic.statuses.current'),
                            inactive: t('monastic.statuses.transferred'),
                        }}
                    />
                ),
            },
            {
                accessor: 'is_published',
                title: t('monastic.table.publicationStatus'),
                sortable: true,
                width: 120,
                render: (row) => (
                    <StatusBadge
                        status={row.is_published ? 'published' : 'inactive'}
                        labels={{
                            published: t('monastic.statuses.published'),
                            inactive: t('monastic.statuses.hidden'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
