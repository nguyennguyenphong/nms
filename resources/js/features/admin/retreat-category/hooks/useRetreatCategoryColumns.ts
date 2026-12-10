import { useMemo } from 'react';

import type { RetreatCategory } from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseRetreatCategoryColumnsProps {
    rowOffset: number;
}

export default function useRetreatCategoryColumns({
    rowOffset,
}: UseRetreatCategoryColumnsProps): DataTableColumn<RetreatCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('retreatCategory.index'),
                width: 68,
                textAlign: 'center',
                sortable: false,
                toggleable: false,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'retreat_category_name',
                title: t('retreatCategory.retreatCategoryName'),
                sortable: true,
                toggleable: false,
            },
        ],
        [rowOffset, t],
    );
}
