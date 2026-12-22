import { Link } from '@inertiajs/react';
import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import { PRIORITY_COLORS } from '@/features/admin/temple-web-announcements/constants';
import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge, StatusBadge } from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';

export function useTempleWebAnnouncementColumns() {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<TempleWebAnnouncementItem>[]>(
        () => [
            {
                accessor: 'title',
                title: t('templeWebAnnouncements.title'),
                sortable: true,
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
            {
                accessor: 'announcement_type',
                title: t('templeWebAnnouncements.announcementType'),
                sortable: true,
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
                            active: t('templeWebAnnouncements.statuses.published'),
                            pending: t('templeWebAnnouncements.statuses.draft'),
                            inactive: t('templeWebAnnouncements.statuses.archived'),
                        }}
                    />
                ),
            },
            {
                accessor: 'recipients_count',
                title: t('templeWebAnnouncements.recipientsCount'),
                sortable: false,
                render: (record) => (
                    <AppText size="sm">
                        {record.recipients_count} / {record.read_recipients_count}
                    </AppText>
                ),
            },
        ],
        [t],
    );
}
