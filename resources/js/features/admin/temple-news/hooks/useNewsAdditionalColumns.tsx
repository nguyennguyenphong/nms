import { Anchor, Badge, Group } from '@mantine/core';
import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { TempleNews } from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseNewsAdditionalColumnsProps {
    onEdit: (news: TempleNews) => void;
    onDelete: (news: TempleNews) => void;
}

const PRIORITY_COLORS: Record<number, string> = {
    2: 'red',
    1: 'blue',
    0: 'gray',
};

export default function useNewsAdditionalColumns({
    onEdit,
    onDelete,
}: UseNewsAdditionalColumnsProps): DataTableColumn<TempleNews>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'category_name',
                title: t('templeNews.newsCategory'),
                sortable: false,
                toggleable: true,
                render: (item) =>
                    item.category_name && item.category_url ? (
                        <Anchor
                            component={Link}
                            href={item.category_url}
                            size="sm"
                            fw={500}
                            onClick={(e) => e.stopPropagation()}
                        >
                            {item.category_name}
                        </Anchor>
                    ) : (
                        item.category_name || '—'
                    ),
            },
            {
                accessor: 'slug',
                title: t('templeNews.slug'),
                sortable: true,
                toggleable: true,
                render: (item) => item.slug || '—',
            },
            {
                accessor: 'summary',
                title: t('templeNews.summary'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (item) => item.summary || '—',
            },
            {
                accessor: 'priority_level',
                title: t('templeNews.priorityLevel'),
                sortable: true,
                toggleable: true,
                render: (item) => (
                    <Badge
                        size="sm"
                        variant="light"
                        color={PRIORITY_COLORS[item.priority_level] ?? 'blue'}
                    >
                        {item.priority_label}
                    </Badge>
                ),
            },
            {
                accessor: 'status',
                title: t('templeNews.status'),
                sortable: true,
                toggleable: true,
                render: (item) => (
                    <StatusBadge
                        status={item.status === 'published' ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeNews.newsStatuses.published'),
                            inactive:
                                item.status === 'archived'
                                    ? t('templeNews.newsStatuses.archived')
                                    : t('templeNews.newsStatuses.draft'),
                        }}
                    />
                ),
            },
            {
                accessor: 'published_at',
                title: t('templeNews.publishedAt'),
                sortable: true,
                toggleable: true,
                render: (item) => item.published_at || '—',
            },
            {
                accessor: 'view_count',
                title: t('templeNews.viewCount'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            ...(
                [
                    { key: 'is_public', titleKey: 'templeNews.isPublic' },
                    { key: 'is_featured', titleKey: 'templeNews.isFeatured' },
                    { key: 'is_breaking', titleKey: 'templeNews.isBreaking' },
                    { key: 'is_repeated', titleKey: 'templeNews.isRepeated' },
                    { key: 'allow_comment', titleKey: 'templeNews.allowComment' },
                    { key: 'allow_share', titleKey: 'templeNews.allowShare' },
                    { key: 'allow_download', titleKey: 'templeNews.allowDownload' },
                    { key: 'allow_print', titleKey: 'templeNews.allowPrint' },
                ] as const
            ).map(({ key, titleKey }) => ({
                accessor: key,
                title: t(titleKey),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (item: TempleNews) =>
                    item.content_setting?.[key] ? (
                        <StatusBadge
                            status="active"
                            labels={{ active: '✓' }}
                        />
                    ) : (
                        '—'
                    ),
            })),
            {
                accessor: 'author_name',
                title: t('templeNews.author'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (item) => item.author_name || '—',
            },
            {
                accessor: 'created_at',
                title: t('templeNews.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (item) => item.created_at || '—',
            },
            {
                accessor: 'creator_name',
                title: t('templeNews.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (item) => item.creator_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeNews.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (item) => item.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeNews.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (item) => item.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeNews.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (item) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(item)}
                                aria-label={`${t('actions.edit')}: ${item.title}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                title={t('actions.delete')}
                                onClick={() => onDelete(item)}
                                aria-label={`${t('actions.delete')}: ${item.title}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t, onEdit, onDelete],
    );
}
