import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';

import type { Donation } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import AppText from '@/shared/ui/typography/AppText';

export function useDonationAdditionalColumns(
    _locale: string,
): DataTableColumn<Donation>[] {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    return [
        {
            accessor: 'fund_name',
            title: t('donation.fund'),
            noWrap: true,
            toggleable: true,
            render: (record) => record.fund_name ?? '—',
        },
        {
            accessor: 'buddhist_name',
            title: t('donation.buddhist'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => {
                if (!record.buddhist_name) {
                    return '—';
                }

                return record.buddhist_phap_danh
                    ? `${record.buddhist_name} (${record.buddhist_phap_danh})`
                    : record.buddhist_name;
            },
        },
        {
            accessor: 'donor_phone',
            title: t('donation.donorPhone'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.donor_phone || '—',
        },
        {
            accessor: 'donor_email',
            title: t('donation.donorEmail'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.donor_email || '—',
        },
        {
            accessor: 'is_anonymous',
            title: t('donation.isAnonymous'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => (
                <StatusBadge
                    status={record.is_anonymous ? 'published' : 'inactive'}
                    labels={{
                        published: t('actions.yes'),
                        inactive: t('actions.no'),
                    }}
                />
            ),
        },
        {
            accessor: 'amount',
            title: t('donation.amount'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => (
                <AppText size="sm" fw={600}>
                    {record.amount > 0
                        ? `${numberFormat.format(record.amount)} ${record.currency}`
                        : record.payment_reference || t('donation.inKindBadge')}
                </AppText>
            ),
        },
        {
            accessor: 'currency',
            title: t('donation.currency'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.currency || '—',
        },
        {
            accessor: 'payment_method',
            title: t('donation.paymentMethod'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => {
                const key = `donation.paymentMethodOptions.${record.payment_method}` as const;
                const translated = t(key as Parameters<typeof t>[0]);
                return translated !== key
                    ? translated
                    : record.payment_method_label || record.payment_method;
            },
        },
        {
            accessor: 'payment_reference',
            title: t('donation.paymentReference'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.payment_reference || '—',
        },
        {
            accessor: 'dedication_note',
            title: t('donation.dedicationNote'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.dedication_note || '—',
        },
        {
            accessor: 'event_title',
            title: t('donation.relatedEvent'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.event_title || '—',
        },
        {
            accessor: 'charity_activity_title',
            title: t('donation.charityActivity'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.charity_activity_title || '—',
        },
        {
            accessor: 'status',
            title: t('donation.status'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => (
                <StatusBadge
                    status={record.status}
                    labels={{
                        pending: t('donation.statusOptions.pending'),
                        confirmed: t('donation.statusOptions.confirmed'),
                        failed: t('donation.statusOptions.failed'),
                        refunded: t('donation.statusOptions.refunded'),
                        cancelled: t('donation.statusOptions.cancelled'),
                    }}
                />
            ),
        },
        {
            accessor: 'confirmed_at',
            title: t('donation.confirmedAt'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.confirmed_at ?? '—',
        },
        {
            accessor: 'receipt_issued',
            title: t('donation.receiptIssued'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => (
                <StatusBadge
                    status={record.receipt_issued ? 'confirmed' : 'inactive'}
                    labels={{
                        confirmed: t('actions.yes'),
                        inactive: t('actions.no'),
                    }}
                />
            ),
        },
        {
            accessor: 'receipt_url',
            title: t('donation.receiptUrl'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.receipt_url || '—',
        },
        {
            accessor: 'created_at',
            title: t('donation.createdAt'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.created_at_formatted ?? record.created_at ?? '—',
        },
        {
            accessor: 'created_name',
            title: t('donation.createdBy'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('donation.updatedAt'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => record.updated_at_formatted ?? record.updated_at ?? '—',
        },
        {
            accessor: 'updated_name',
            title: t('donation.updatedBy'),
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t('donation.actions'),
            textAlign: 'right',
            toggleable: false,
            render: (record) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    {record.detail_url && (
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => router.visit(record.detail_url!)}
                                aria-label={`${t('actions.edit')}: ${record.donor_name}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                    {record.delete_confirmation_url && (
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                title={t('actions.delete')}
                                onClick={() => router.visit(record.delete_confirmation_url!)}
                                aria-label={`${t('actions.delete')}: ${record.donor_name}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}
                </Group>
            ),
        },
    ];
}
