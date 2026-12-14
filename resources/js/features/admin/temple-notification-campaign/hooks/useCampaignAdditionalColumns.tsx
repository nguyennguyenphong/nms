import { Badge, Group } from '@mantine/core';
import { router } from '@inertiajs/react';

import type { TempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useCampaignAdditionalColumns(): DataTableColumn<TempleNotificationCampaign>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'category_name',
            title: t('templeNotificationCampaign.category'),
            sortable: false,
            toggleable: true,
            render: (campaign) => campaign.category_name || '—',
        },
        {
            accessor: 'template_title',
            title: t('templeNotificationCampaign.template'),
            sortable: false,
            toggleable: true,
            render: (campaign) => campaign.template_title || '—',
        },
        {
            accessor: 'channel',
            title: t('templeNotificationCampaign.channel'),
            sortable: true,
            toggleable: true,
            render: (campaign) => (
                <Badge size="sm" variant="light" color="indigo">
                    {campaign.channel_label || campaign.channel}
                </Badge>
            ),
        },
        {
            accessor: 'target_type',
            title: t('templeNotificationCampaign.targetType'),
            sortable: true,
            toggleable: true,
            render: (campaign) => campaign.target_type_label || campaign.target_type,
        },
        {
            accessor: 'schedule_type',
            title: t('templeNotificationCampaign.scheduleType'),
            sortable: true,
            toggleable: true,
            render: (campaign) => campaign.schedule_type_label || campaign.schedule_type,
        },
        {
            accessor: 'scheduled_at',
            title: t('templeNotificationCampaign.scheduledAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (campaign) => campaign.scheduled_at_formatted || '—',
        },
        {
            accessor: 'recipient_count',
            title: t('templeNotificationCampaign.recipientCount'),
            sortable: false,
            toggleable: true,
            render: (campaign) => `${campaign.sent_count}/${campaign.recipient_count}`,
        },
        {
            accessor: 'status',
            title: t('templeNotificationCampaign.status'),
            sortable: true,
            toggleable: true,
            render: (campaign) => (
                <StatusBadge
                    status={campaign.status}
                    labels={{ [campaign.status]: campaign.status_label }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('templeNotificationCampaign.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (campaign) => campaign.created_at_formatted || '—',
        },
        {
            accessor: 'updated_at',
            title: t('templeNotificationCampaign.updatedAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (campaign) => campaign.updated_at_formatted || '—',
        },
        {
            accessor: 'actions',
            title: t('templeNotificationCampaign.actions'),
            sortable: false,
            toggleable: false,
            textAlign: 'right',
            render: (campaign) => (
                <Group gap={4} justify="flex-end" wrap="nowrap">
                    <AppTooltip label={t('actions.view')}>
                        <AppActionIcon
                            variant="subtle"
                            color="blue"
                            onClick={(event) => {
                                event.stopPropagation();
                                router.visit(campaign.detail_url);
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
                                router.visit(campaign.delete_confirmation_url);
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
