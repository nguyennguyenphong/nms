import { router } from '@inertiajs/react';
import { Avatar, Group, Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { MonasticItem } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

interface UseMonasticColumnsOptions {
    page: number;
    perPage: number;
}

function resolveAvatarUrl(path: string | null): string | undefined {
    if (!path) {
        return undefined;
    }

    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export function useMonasticColumns({
    page,
    perPage,
}: UseMonasticColumnsOptions): DataTableColumn<MonasticItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('monastic.table.index'),
                width: 68,
                textAlign: 'center',
                toggleable: false,
                render: (_row, index) => (page - 1) * perPage + index + 1,
            },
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
            {
                accessor: 'updated_at',
                title: t('monastic.table.updatedAt'),
                sortable: true,
                width: 165,
                render: (row) => row.updated_at || '—',
            },
            {
                accessor: 'actions',
                title: t('monastic.table.actions'),
                width: 100,
                textAlign: 'right',
                toggleable: false,
                render: (row) => (
                    <Group gap="xs" justify="flex-end" wrap="nowrap">
                        <AppTooltip label={t('actions.view')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                onClick={() => router.visit(row.detail_url)}
                                aria-label={t('actions.view')}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                onClick={() => router.visit(row.delete_confirmation_url)}
                                aria-label={t('actions.delete')}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [page, perPage, t],
    );
}
