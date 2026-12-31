import { Badge } from '@mantine/core';
import { useMemo } from 'react';

import type { NotificationCategory } from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';

export default function useNotificationCategoryAdditionalColumns(): DataTableColumn<NotificationCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'parent_id',
                title: t('templeNotificationCategory.parentCategory'),
                sortable: true,
                toggleable: true,
                render: (category) =>
                    category.parent_name ||
                    t('templeNotificationCategory.rootCategory'),
            },
            {
                accessor: 'depth_level',
                title: t('templeNotificationCategory.depthLevel'),
                textAlign: 'center',
                sortable: false,
                toggleable: true,
                render: (category) => (
                    <Badge
                        size="sm"
                        variant="light"
                        color={
                            category.depth_level === 1
                                ? 'blue'
                                : category.depth_level === 2
                                  ? 'teal'
                                  : 'violet'
                        }
                    >
                        {t('templeNotificationCategory.levelBadge', {
                            level: category.depth_level,
                        })}
                    </Badge>
                ),
            },
            {
                accessor: 'slug',
                title: t('templeNotificationCategory.slug'),
                sortable: true,
                toggleable: true,
                render: (category) => category.slug || '—',
            },
            {
                accessor: 'display_order',
                title: t('templeNotificationCategory.displayOrder'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'is_active',
                title: t('templeNotificationCategory.active'),
                sortable: true,
                toggleable: true,
                render: (category) => (
                    <StatusBadge
                        status={category.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('stats.active'),
                            inactive: t('stats.hidden'),
                        }}
                    />
                ),
            },
            {
                accessor: 'creator_name',
                title: t('templeNotificationCategory.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.creator_name || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeNotificationCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
        ],
        [t],
    );
}
