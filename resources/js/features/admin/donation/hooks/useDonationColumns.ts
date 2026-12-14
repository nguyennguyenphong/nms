import type { Donation } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useDonationColumns(rowOffset = 0): DataTableColumn<Donation>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'index',
            title: t('donation.index'),
            textAlign: 'center',
            width: 72,
            noWrap: true,
            toggleable: false,
            render: (_record, index) => rowOffset + index + 1,
        },
        {
            accessor: 'donor_name',
            title: t('donation.donorName'),
            sortable: true,
            noWrap: true,
            toggleable: false,
            render: (record) =>
                record.is_anonymous
                    ? `${record.donor_name} (${t('donation.anonymousLabel')})`
                    : record.donor_name,
        },
    ];
}
