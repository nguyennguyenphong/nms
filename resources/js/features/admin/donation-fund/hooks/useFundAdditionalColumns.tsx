import type { DonationFund } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { useSystemFormat } from '@/shared/utils/systemFormat';

export default function useFundAdditionalColumns(): DataTableColumn<DonationFund>[] {
    const { t } = useTranslation();
    const { formatCurrency } = useSystemFormat();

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
            render: (fund) =>
                fund.goal_amount !== null
                    ? formatCurrency(fund.goal_amount)
                    : t('donationFund.unlimited'),
        },
        {
            accessor: 'raised_amount',
            title: t('donationFund.raisedAmount'),
            sortable: true,
            toggleable: true,
            render: (fund) => formatCurrency(fund.raised_amount),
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
    ];
}
