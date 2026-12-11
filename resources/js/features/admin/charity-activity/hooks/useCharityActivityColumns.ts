import type { CharityActivity } from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n/useTranslation';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useCharityActivityColumns(rowOffset = 0): DataTableColumn<CharityActivity>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'index',
            title: t('charityActivity.index'),
            sortable: false,
            toggleable: false,
            render: (_activity, index) => rowOffset + index + 1,
        },
        {
            accessor: 'title',
            title: t('charityActivity.title'),
            sortable: true,
            toggleable: false,
            render: (activity) => activity.title,
        },
    ];
}
