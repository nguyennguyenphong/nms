import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { NotificationCategory } from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseNotificationCategoryAdditionalColumnsProps {
    onEdit: (category: NotificationCategory) => void;
    onDelete: (category: NotificationCategory) => void;
}

export default function useNotificationCategoryAdditionalColumns({
    onEdit,
    onDelete,
}: UseNotificationCategoryAdditionalColumnsProps): DataTableColumn<NotificationCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'parent_id',
                title: t('templeNotificationCategory.parentCategory'),
                sortable: true,
                toggleable: true,
                render: (category) =>
                    category.parent_name || t('templeNotificationCategory.rootCategory'),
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
                accessor: 'created_at',
                title: t('templeNotificationCategory.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.created_at || '—',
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
                accessor: 'updated_at',
                title: t('templeNotificationCategory.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (category) => category.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeNotificationCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeNotificationCategory.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (category) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('overlay.tooltip.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(category)}
                                aria-label={`${t('actions.edit')}: ${category.notification_category_name}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip
                            label={t('overlay.tooltip.delete')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.delete')}
                                onClick={() => onDelete(category)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${category.notification_category_name}`}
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
