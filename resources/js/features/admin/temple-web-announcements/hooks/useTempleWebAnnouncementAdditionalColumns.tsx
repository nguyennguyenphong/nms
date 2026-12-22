import { router } from '@inertiajs/react';
import { useMemo } from 'react';

import { PRIORITY_COLORS } from '@/features/admin/temple-web-announcements/constants';
import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge, AppGroup, StatusBadge } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import { AppText } from '@/shared/ui/typography/AppText';

export function useTempleWebAnnouncementAdditionalColumns(): DataTableColumn<TempleWebAnnouncementItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<TempleWebAnnouncementItem>[]>(
        () => [
            {
                accessor: 'announcement_type',
                title: t('templeWebAnnouncements.announcementType'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => {
                    const key = `templeWebAnnouncements.announcementTypes.${record.announcement_type}` as Parameters<
                        typeof t
                    >[0];

                    return (
                        <AppBadge variant="light" color="indigo">
                            {t(key)}
                        </AppBadge>
                    );
                },
            },
            {
                accessor: 'audience_type',
                title: t('templeWebAnnouncements.audienceType'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => {
                    const key = `templeWebAnnouncements.audienceTypes.${record.audience_type}` as Parameters<
                        typeof t
                    >[0];

                    return (
                        <AppBadge variant="light" color="cyan">
                            {t(key)}
                        </AppBadge>
                    );
                },
            },
            {
                accessor: 'priority',
                title: t('templeWebAnnouncements.priority'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => {
                    const key = `templeWebAnnouncements.priorities.${record.priority}` as Parameters<
                        typeof t
                    >[0];

                    return (
                        <AppBadge
                            variant="light"
                            color={PRIORITY_COLORS[record.priority] ?? 'gray'}
                        >
                            {t(key)}
                        </AppBadge>
                    );
                },
            },
            {
                accessor: 'status',
                title: t('templeWebAnnouncements.status'),
                sortable: true,
                toggleable: true,
                render: (record) => (
                    <StatusBadge
                        status={
                            record.status === 'published'
                                ? 'active'
                                : record.status === 'archived'
                                  ? 'inactive'
                                  : 'pending'
                        }
                        labels={{
                            active: t(
                                'templeWebAnnouncements.statuses.published',
                            ),
                            pending: t('templeWebAnnouncements.statuses.draft'),
                            inactive: t(
                                'templeWebAnnouncements.statuses.archived',
                            ),
                        }}
                    />
                ),
            },
            {
                accessor: 'recipients_count',
                title: t('templeWebAnnouncements.recipientsCount'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => (
                    <AppText size="sm">
                        {record.recipients_count} / {record.read_recipients_count}
                    </AppText>
                ),
            },
            {
                accessor: 'slug',
                title: t('templeWebAnnouncements.slug'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
            },
            {
                accessor: 'display_channel',
                title: t('templeWebAnnouncements.displayChannel'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => {
                    const key = `templeWebAnnouncements.displayChannels.${record.display_channel}` as Parameters<
                        typeof t
                    >[0];

                    return t(key);
                },
            },
            {
                accessor: 'is_pinned',
                title: t('templeWebAnnouncements.isPinned'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => (
                    <AppBadge
                        color={record.is_pinned ? 'blue' : 'gray'}
                        variant="light"
                    >
                        {record.is_pinned
                            ? t('templeWebAnnouncements.yes')
                            : t('templeWebAnnouncements.no')}
                    </AppBadge>
                ),
            },
            {
                accessor: 'dispatched_at',
                title: t('templeWebAnnouncements.dispatchedAt'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.dispatched_at ?? '—',
            },
            {
                accessor: 'publish_start',
                title: t('templeWebAnnouncements.publishStart'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.publish_start ?? '—',
            },
            {
                accessor: 'publish_end',
                title: t('templeWebAnnouncements.publishEnd'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.publish_end ?? '—',
            },
            {
                accessor: 'created_by',
                title: t('templeWebAnnouncements.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_by ?? '—',
            },
            {
                accessor: 'updated_by',
                title: t('templeWebAnnouncements.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.updated_by ?? '—',
            },
            {
                accessor: 'created_at',
                title: t('table.createdAt'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_at ?? '—',
            },
            {
                accessor: 'updated_at',
                title: t('table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.updated_at ?? '—',
            },
            {
                accessor: 'actions',
                title: t('table.actions'),
                width: 110,
                textAlign: 'center',
                toggleable: false,
                render: (record) => (
                    <AppGroup gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.view')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.view')}
                                onClick={() => router.visit(record.urls.show)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')}>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                aria-label={t('actions.delete')}
                                onClick={() => router.visit(record.urls.delete)}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </AppGroup>
                ),
            },
        ],
        [t],
    );
}
