import { Link, router } from '@inertiajs/react';
import { Anchor, Badge, Group, Text } from '@mantine/core';

import type { TempleScripture } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useScriptureAdditionalColumns(): DataTableColumn<TempleScripture>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'category_name',
            title: t('templeScripture.category'),
            sortable: false,
            toggleable: true,
            render: (record) =>
                record.category_name && record.category_url ? (
                    <Anchor
                        component={Link}
                        href={record.category_url}
                        size="sm"
                        fw={500}
                        onClick={(event) => event.stopPropagation()}
                    >
                        {record.category_name}
                    </Anchor>
                ) : (
                    record.category_name || '—'
                ),
        },
        {
            accessor: 'author',
            title: t('templeScripture.author'),
            sortable: true,
            toggleable: true,
            render: (record) => record.author || '—',
        },
        {
            accessor: 'translator',
            title: t('templeScripture.translator'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.translator || '—',
        },
        {
            accessor: 'slug',
            title: t('templeScripture.slug'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.slug || '—',
        },
        {
            accessor: 'download_count',
            title: t('templeScripture.downloadCount'),
            sortable: true,
            toggleable: true,
            textAlign: 'center',
            render: (record) => (
                <Text size="sm" fw={500}>
                    {record.download_count}
                </Text>
            ),
        },
        {
            accessor: 'view_count',
            title: t('templeScripture.viewCount'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            textAlign: 'center',
            render: (record) => (
                <Text size="sm" fw={500}>
                    {record.view_count}
                </Text>
            ),
        },
        {
            accessor: 'is_featured',
            title: t('templeScripture.featured'),
            sortable: true,
            toggleable: true,
            render: (record) =>
                record.is_featured ? (
                    <Badge size="sm" variant="light" color="yellow">
                        {t('templeScripture.featuredYes')}
                    </Badge>
                ) : (
                    <Text size="sm" c="dimmed">
                        —
                    </Text>
                ),
        },
        {
            accessor: 'is_public',
            title: t('templeScripture.status'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <StatusBadge
                    active={record.is_public}
                    activeLabel={t('templeScripture.statusPublic')}
                    inactiveLabel={t('templeScripture.statusHidden')}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('templeScripture.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.created_at_formatted ?? record.created_at ?? '—',
        },
        {
            accessor: 'creator_name',
            title: t('templeScripture.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.creator_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('templeScripture.updatedAt'),
            sortable: true,
            toggleable: true,
            render: (record) => record.updated_at_formatted ?? record.updated_at ?? '—',
        },
        {
            accessor: 'updater_name',
            title: t('templeScripture.updatedBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.updater_name || '—',
        },
        {
            accessor: 'actions',
            title: t('templeScripture.actions'),
            width: 110,
            textAlign: 'center',
            sortable: false,
            toggleable: false,
            render: (record) => (
                <Group gap="xs" justify="center" wrap="nowrap" onClick={(event) => event.stopPropagation()}>
                    {record.detail_url && (
                        <AppTooltip label={t('actions.edit')}>
                            <AppActionIcon
                                variant="subtle"
                                color="blue"
                                onClick={() => router.visit(record.detail_url!)}
                                aria-label={t('actions.edit')}
                            >
                                <Icon name="edit" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                    {record.delete_url && (
                        <AppTooltip label={t('actions.delete')}>
                            <AppActionIcon
                                variant="subtle"
                                color="red"
                                onClick={() => router.visit(record.delete_url!)}
                                aria-label={t('actions.delete')}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                </Group>
            ),
        },
    ];
}
