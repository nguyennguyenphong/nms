import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge } from '@/shared/ui';

export function useTempleWebAnnouncementAdditionalColumns() {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<TempleWebAnnouncementItem>[]>(
        () => [
            {
                accessor: 'slug',
                title: t('templeWebAnnouncements.slug'),
                sortable: false,
            },
            {
                accessor: 'display_channel',
                title: t('templeWebAnnouncements.displayChannel'),
                sortable: false,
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
                render: (record) => record.dispatched_at ?? '-',
            },
            {
                accessor: 'publish_start',
                title: t('templeWebAnnouncements.publishStart'),
                sortable: false,
                render: (record) => record.publish_start ?? '-',
            },
            {
                accessor: 'publish_end',
                title: t('templeWebAnnouncements.publishEnd'),
                sortable: false,
                render: (record) => record.publish_end ?? '-',
            },
            {
                accessor: 'updated_at',
                title: t('templeWebAnnouncements.updatedAt'),
                sortable: true,
                render: (record) => record.updated_at ?? '-',
            },
        ],
        [t],
    );
}
