import { router } from '@inertiajs/react';
import { ActionIcon, Group, Tooltip } from '@mantine/core';

import type { Donation } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppText from '@/shared/ui/typography/AppText';

export function useDonationAdditionalColumns(
    locale: string,
): DataTableColumn<Donation>[] {
    const { t } = useTranslation();
    const numberFormat = new Intl.NumberFormat(locale);

    return [
        {
            accessor: 'fund_name',
            title: t('donation.fund'),
            noWrap: true,
            toggleable: true,
            render: (record) => record.fund_name ?? '-',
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
            accessor: 'payment_method',
            title: t('donation.paymentMethod'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => {
                const key = `donation.paymentMethodOptions.${record.payment_method}` as const;
                const translated = t(key as Parameters<typeof t>[0]);
                return translated || record.payment_method_label || record.payment_method;
            },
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
                        [record.status]: t(
                            `donation.statusOptions.${record.status}` as Parameters<typeof t>[0],
                        ),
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
            render: (record) => record.confirmed_at ?? '-',
        },
        {
            accessor: 'created_at',
            title: t('donation.createdAt'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => record.created_at_formatted ?? record.created_at ?? '-',
        },
        {
            accessor: 'updated_at',
            title: t('donation.updatedAt'),
            sortable: true,
            noWrap: true,
            toggleable: true,
            render: (record) => record.updated_at_formatted ?? record.updated_at ?? '-',
        },
        {
            accessor: 'actions',
            title: t('donation.actions'),
            textAlign: 'center',
            width: 160,
            noWrap: true,
            toggleable: false,
            render: (record) => (
                <Group gap={6} justify="center" wrap="nowrap">
                    {record.detail_url && (
                        <Tooltip label={t('actions.edit')}>
                            <ActionIcon
                                variant="subtle"
                                color="blue"
                                onClick={() => router.visit(record.detail_url!)}
                                aria-label={t('actions.edit')}
                            >
                                <Icon name="pencil" size={16} />
                            </ActionIcon>
                        </Tooltip>
                    )}
                    {record.delete_confirmation_url && (
                        <Tooltip label={t('actions.delete')}>
                            <ActionIcon
                                variant="subtle"
                                color="red"
                                onClick={() => router.visit(record.delete_confirmation_url!)}
                                aria-label={t('actions.delete')}
                            >
                                <Icon name="trash" size={16} />
                            </ActionIcon>
                        </Tooltip>
                    )}
                </Group>
            ),
        },
    ];
}
