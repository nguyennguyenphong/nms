import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { DonationFund } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useFundAdditionalColumns(locale: string): DataTableColumn<DonationFund>[] {
    const { t } = useTranslation();
    const currencyFormat = useMemo(
        () => new Intl.NumberFormat(locale, { style: 'currency', currency: 'VND', maximumFractionDigits: 0 }),
        [locale],
    );

    return [
        {
            accessor: 'slug',
            title: t('donationFund.slug'),
            sortable: true,
            toggleable: true,
            render: (fund) => fund.slug || '—',
        },
        {
            accessor: 'goal_amount',
            title: t('donationFund.goalAmount'),
            sortable: true,
            toggleable: true,
            render: (fund) => (fund.goal_amount !== null ? currencyFormat.format(fund.goal_amount) : t('donationFund.unlimited')),
        },
        {
            accessor: 'raised_amount',
            title: t('donationFund.raisedAmount'),
            sortable: true,
            toggleable: true,
            render: (fund) => currencyFormat.format(fund.raised_amount),
        },
        {
            accessor: 'start_date',
            title: t('donationFund.startDate'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (fund) => fund.start_date || '—',
        },
        {
            accessor: 'end_date',
            title: t('donationFund.endDate'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (fund) => fund.end_date || t('donationFund.ongoing'),
        },
        {
            accessor: 'display_order',
            title: t('donationFund.displayOrder'),
            sortable: true,
            toggleable: true,
            render: (fund) => fund.display_order,
        },
        {
            accessor: 'is_active',
            title: t('donationFund.status'),
            sortable: true,
            toggleable: true,
            render: (fund) => (
                <StatusBadge
                    status={fund.is_active ? 'active' : 'inactive'}
                    labels={{
                        active: t('donationFund.statusActive'),
                        inactive: t('donationFund.statusHidden'),
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('donationFund.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (fund) => fund.created_at_formatted || '—',
        },
        {
            accessor: 'created_name',
            title: t('donationFund.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (fund) => fund.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('donationFund.updatedAt'),
            sortable: true,
            toggleable: true,
            render: (fund) => fund.updated_at_formatted || '—',
        },
        {
            accessor: 'updated_name',
            title: t('donationFund.updatedBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (fund) => fund.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t('donationFund.actions'),
            textAlign: 'right',
            toggleable: false,
            render: (fund) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    {fund.detail_url && (
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => router.visit(fund.detail_url!)}
                                aria-label={`${t('actions.edit')}: ${fund.fund_name}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    )}

                    {fund.delete_confirmation_url && (
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                title={t('actions.delete')}
                                onClick={() => router.visit(fund.delete_confirmation_url!)}
                                aria-label={`${t('actions.delete')}: ${fund.fund_name}`}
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
