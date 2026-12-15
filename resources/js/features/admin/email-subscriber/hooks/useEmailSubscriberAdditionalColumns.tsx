import { router } from '@inertiajs/react';
import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { EmailSubscriberItem } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

const STATUS_COLORS: Record<string, string> = {
    active: 'green',
    verified: 'teal',
    pending: 'yellow',
    unsubscribed: 'gray',
};

export function useEmailSubscriberAdditionalColumns(): DataTableColumn<EmailSubscriberItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'phone',
                title: t('emailSubscriber.table.phone'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.phone || '—',
            },
            {
                accessor: 'subscription_type',
                title: t('emailSubscriber.table.subscriptionType'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (row) => {
                    const map: Record<string, string> = {
                        all: t('templeNotificationCampaign.subscriptionTypes.all'),
                        notifications: t(
                            'templeNotificationCampaign.subscriptionTypes.notifications',
                        ),
                        events: t('templeNotificationCampaign.subscriptionTypes.events'),
                        news: t('templeNotificationCampaign.subscriptionTypes.news'),
                        dharma: t('templeNotificationCampaign.subscriptionTypes.dharma'),
                        charity: t(
                            'templeNotificationCampaign.subscriptionTypes.charity',
                        ),
                        weekly: t('templeNotificationCampaign.subscriptionTypes.weekly'),
                    };
                    return map[row.subscription_type] ?? (row.subscription_type || '—');
                },
            },
            {
                accessor: 'subscribed_types',
                title: t('emailSubscriber.table.subscribedTypes'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 240,
                render: (row) => {
                    if (row.subscription_type === 'all') {
                        return (
                            <Badge variant="light" color="blue" size="sm">
                                {t('templeNotificationCampaign.subscriptionTypes.all')}
                            </Badge>
                        );
                    }

                    const types = Array.isArray(row.subscribed_types)
                        ? row.subscribed_types
                        : [];

                    if (types.length === 0) {
                        return '—';
                    }

                    const labelMap: Record<string, string> = {
                        notifications: t(
                            'templeNotificationCampaign.subscriptionTypes.notifications',
                        ),
                        events: t('templeNotificationCampaign.subscriptionTypes.events'),
                        news: t('templeNotificationCampaign.subscriptionTypes.news'),
                        dharma: t('templeNotificationCampaign.subscriptionTypes.dharma'),
                        charity: t(
                            'templeNotificationCampaign.subscriptionTypes.charity',
                        ),
                    };

                    return (
                        <Group gap={4} wrap="wrap">
                            {types.map((type) => (
                                <Badge key={type} variant="dot" color="teal" size="xs">
                                    {labelMap[type] ?? type}
                                </Badge>
                            ))}
                        </Group>
                    );
                },
            },
            {
                accessor: 'frequency',
                title: t('emailSubscriber.table.frequency'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => {
                    if (row.frequency === 'daily') {
                        return t('templeNotificationCampaign.subscriptionFrequencies.daily');
                    }
                    if (row.frequency === 'weekly') {
                        return t('templeNotificationCampaign.subscriptionFrequencies.weekly');
                    }
                    if (row.frequency === 'monthly') {
                        return t('templeNotificationCampaign.subscriptionFrequencies.monthly');
                    }
                    return row.frequency || '—';
                },
            },
            {
                accessor: 'locale',
                title: t('emailSubscriber.table.locale'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => {
                    const localeMap: Record<string, string> = {
                        vi: 'Tiếng Việt',
                        en: 'English',
                        zh: '中文',
                    };
                    return localeMap[row.locale] ?? (row.locale || '—');
                },
            },
            {
                accessor: 'status',
                title: t('emailSubscriber.table.status'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => {
                    const labelMap: Record<string, string> = {
                        active: t('emailSubscriber.statuses.active'),
                        verified: t('emailSubscriber.statuses.verified'),
                        pending: t('emailSubscriber.statuses.pending'),
                        unsubscribed: t('emailSubscriber.statuses.unsubscribed'),
                    };

                    return (
                        <Badge
                            variant="light"
                            color={STATUS_COLORS[row.status] ?? 'gray'}
                            size="sm"
                        >
                            {labelMap[row.status] ?? row.status}
                        </Badge>
                    );
                },
            },
            {
                accessor: 'subscribed_at',
                title: t('emailSubscriber.table.subscribedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.subscribed_at || '—',
            },
            {
                accessor: 'verified_at',
                title: t('emailSubscriber.table.verifiedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.verified_at || '—',
            },
            {
                accessor: 'last_sent_at',
                title: t('emailSubscriber.table.lastSentAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.last_sent_at || '—',
            },
            {
                accessor: 'unsubscribed_at',
                title: t('emailSubscriber.table.unsubscribedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.unsubscribed_at || '—',
            },
            {
                accessor: 'created_at',
                title: t('emailSubscriber.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.created_at || '—',
            },
            {
                accessor: 'created_name',
                title: t('emailSubscriber.table.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('emailSubscriber.table.updatedAt'),
                sortable: true,
                toggleable: true,
                width: 165,
                render: (row) => row.updated_at || '—',
            },
            {
                accessor: 'updated_name',
                title: t('emailSubscriber.table.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('emailSubscriber.table.actions'),
                width: 100,
                textAlign: 'right',
                toggleable: false,
                render: (row) => (
                    <Group gap="xs" justify="flex-end" wrap="nowrap">
                        <AppTooltip label={t('actions.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                onClick={() => router.visit(row.detail_url)}
                                aria-label={t('actions.edit')}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                onClick={() => router.visit(row.delete_confirmation_url)}
                                aria-label={t('actions.delete')}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t],
    );
}
