import { Badge, Group } from '@mantine/core';
import { router } from '@inertiajs/react';

import type { TempleNotificationTemplate } from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useTemplateAdditionalColumns(): DataTableColumn<TempleNotificationTemplate>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'slug',
            title: t('templeNotificationTemplate.slug'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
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
            accessor: 'created_name',
            title: t('templeNotificationTemplate.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (template) => template.created_name || '—',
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
            accessor: 'updated_at',
            title: t('templeNotificationTemplate.updatedAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (template) => template.updated_at_formatted || '—',
        },
        {
            accessor: 'actions',
            title: t('templeNotificationTemplate.actions'),
            sortable: false,
            toggleable: false,
            textAlign: 'right',
            render: (template) => (
                <Group gap={4} justify="flex-end" wrap="nowrap">
                    <AppTooltip label={t('actions.view')}>
                        <AppActionIcon
                            variant="subtle"
                            color="blue"
                            onClick={(event) => {
                                event.stopPropagation();
                                router.visit(template.detail_url);
                            }}
                        >
                            <Icon name="eye" size={16} />
                        </AppActionIcon>
                    </AppTooltip>
                    <AppTooltip label={t('actions.delete')}>
                        <AppActionIcon
                            variant="subtle"
                            color="red"
                            onClick={(event) => {
                                event.stopPropagation();
                                router.visit(template.delete_confirmation_url);
                            }}
                        >
                            <Icon name="trash" size={16} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];
}
