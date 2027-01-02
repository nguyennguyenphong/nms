import type { DonationFund } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n/useTranslation';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useFundColumns(): DataTableColumn<DonationFund>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'fund_name',
            title: t('donationFund.fundName'),
            sortable: true,
            toggleable: false,
            render: (fund) => fund.fund_name,
        },
    ];
}
