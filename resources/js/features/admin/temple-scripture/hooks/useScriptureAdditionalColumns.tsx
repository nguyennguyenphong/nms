import { Link, router } from '@inertiajs/react';
import { Anchor, Group } from '@mantine/core';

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
            render: (scripture) =>
                scripture.category_name && scripture.category_url ? (
                    <Anchor
                        component={Link}
                        href={scripture.category_url}
                        size="sm"
                        fw={500}
                        onClick={(event) => event.stopPropagation()}
                    >
                        {scripture.category_name}
                    </Anchor>
                ) : (
                    scripture.category_name || '—'
                ),
        },
        {
            accessor: 'slug',
            title: t('templeScripture.slug'),
            sortable: true,
            toggleable: true,
            render: (scripture) => scripture.slug || '—',
        },
        {
            accessor: 'author',
            title: t('templeScripture.author'),
            sortable: true,
            toggleable: true,
            render: (scripture) => scripture.author || '—',
        },
        {
            accessor: 'translator',
            title: t('templeScripture.translator'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.translator || '—',
        },
        {
            accessor: 'summary',
            title: t('templeScripture.summary'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.summary || '—',
        },
        {
            accessor: 'pdf_page_count',
            title: t('templeScripture.pdfPageCount'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.pdf_page_count ?? '—',
        },
        {
            accessor: 'download_count',
            title: t('templeScripture.downloadCount'),
            sortable: true,
            toggleable: true,
            render: (scripture) => scripture.download_count,
        },
        {
            accessor: 'view_count',
            title: t('templeScripture.viewCount'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.view_count,
        },
        {
            accessor: 'is_featured',
            title: t('templeScripture.featured'),
            sortable: true,
            toggleable: true,
            render: (scripture) => (
                <StatusBadge
                    status={scripture.is_featured ? 'pending' : 'inactive'}
                    labels={{
                        pending: t('templeScripture.featuredYes'),
                        inactive: t('templeScripture.featuredNo'),
                    }}
                />
            ),
        },
        {
            accessor: 'is_downloaded',
            title: t('templeScripture.isDownloaded'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => (
                <StatusBadge
                    status={scripture.is_downloaded ? 'active' : 'inactive'}
                    labels={{
                        active: t('templeScripture.downloadAllowed'),
                        inactive: t('templeScripture.downloadDisabled'),
                    }}
                />
            ),
        },
        {
            accessor: 'is_public',
            title: t('templeScripture.status'),
            sortable: true,
            toggleable: true,
            render: (scripture) => (
                <StatusBadge
                    status={scripture.is_public ? 'active' : 'inactive'}
                    labels={{
                        active: t('templeScripture.statusPublic'),
                        inactive: t('templeScripture.statusHidden'),
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('templeScripture.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.created_at_formatted || '—',
        },
        {
            accessor: 'created_name',
            title: t('templeScripture.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('templeScripture.updatedAt'),
            sortable: true,
            toggleable: true,
            render: (scripture) => scripture.updated_at_formatted || '—',
        },
        {
            accessor: 'updated_name',
            title: t('templeScripture.updatedBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (scripture) => scripture.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t('templeScripture.actions'),
            textAlign: 'right',
            toggleable: false,
            render: (scripture) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    {scripture.detail_url && (
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => router.visit(scripture.detail_url!)}
                                aria-label={`${t('actions.edit')}: ${scripture.title}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}

                    {scripture.delete_confirmation_url && (
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                title={t('actions.delete')}
                                onClick={() => router.visit(scripture.delete_confirmation_url!)}
                                aria-label={`${t('actions.delete')}: ${scripture.title}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                </Group>
            ),
        },
    ];
}
