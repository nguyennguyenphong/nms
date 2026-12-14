import { useMemo } from 'react';

import type { Retreat } from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseRetreatColumnsProps {
    rowOffset: number;
}

export default function useRetreatColumns({
    rowOffset,
}: UseRetreatColumnsProps): DataTableColumn<Retreat>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('retreat.index'),
                width: 68,
                textAlign: 'center',
                sortable: false,
                toggleable: false,
                render: (_retreat, index) => rowOffset + index + 1,
            },
            {
                accessor: 'retreat_name',
                title: t('retreat.retreatName'),
                sortable: true,
                toggleable: false,
            },
        ],
        [rowOffset, t],
    );
}
