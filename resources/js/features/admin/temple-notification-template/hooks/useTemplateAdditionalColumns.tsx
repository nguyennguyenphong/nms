import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { TempleNotificationTemplate } from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseTemplateAdditionalColumnsProps {
    onEdit: (template: TempleNotificationTemplate) => void;
    onDelete: (template: TempleNotificationTemplate) => void;
}

export default function useTemplateAdditionalColumns({
    onEdit,
    onDelete,
}: UseTemplateAdditionalColumnsProps): DataTableColumn<TempleNotificationTemplate>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'slug',
                title: t('templeNotificationTemplate.slug'),
                sortable: true,
                toggleable: true,
                render: (template) => template.slug || '—',
            },
            {
                accessor: 'channel',
                title: t('templeNotificationTemplate.channel'),
                sortable: true,
                toggleable: true,
                render: (template) => (
                    <Badge size="sm" variant="light" color="indigo">
                        {template.channel_label || template.channel}
                    </Badge>
                ),
            },
            {
                accessor: 'subject',
                title: t('templeNotificationTemplate.subject'),
                sortable: false,
                toggleable: true,
                render: (template) => template.subject || '—',
            },
            {
                accessor: 'variables',
                title: t('templeNotificationTemplate.variables'),
                sortable: false,
                toggleable: true,
                render: (template) => {
                    const vars = template.variables ?? [];
                    if (vars.length === 0) {
                        return '—';
                    }

                    return (
                        <Group gap={4} wrap="wrap">
                            {vars.map((variable) => (
                                <Badge key={variable} size="xs" variant="outline" color="gray">
                                    {`{{${variable}}}`}
                                </Badge>
                            ))}
                        </Group>
                    );
                },
            },
            {
                accessor: 'is_active',
                title: t('templeNotificationTemplate.active'),
                sortable: true,
                toggleable: true,
                render: (template) => {
                    const statusKey = template.is_active ? 'active' : 'inactive';
                    return (
                        <StatusBadge
                            status={statusKey}
                            labels={{ [statusKey]: template.status_label }}
                        />
                    );
                },
            },
            {
                accessor: 'created_at',
                title: t('templeNotificationTemplate.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (template) => template.created_at_formatted || '—',
            },
            {
                accessor: 'created_name',
                title: t('templeNotificationTemplate.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (template) => template.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeNotificationTemplate.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (template) => template.updated_at_formatted || '—',
            },
            {
                accessor: 'updated_name',
                title: t('templeNotificationTemplate.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (template) => template.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeNotificationTemplate.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (template) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('overlay.tooltip.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(template)}
                                aria-label={`${t('actions.edit')}: ${template.name}`}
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
                                onClick={() => onDelete(template)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${template.name}`}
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
