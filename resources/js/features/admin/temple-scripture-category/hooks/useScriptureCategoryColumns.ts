import { useMemo } from 'react';

import type { ScriptureCategory } from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseScriptureCategoryColumnsProps {
    rowOffset?: number;
}

export default function useScriptureCategoryColumns({
    rowOffset = 0,
}: UseScriptureCategoryColumnsProps = {}): DataTableColumn<ScriptureCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeScriptureCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'scripture_category_name',
                title: t('templeScriptureCategory.scriptureCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.scripture_category_name,
            },
        ],
        [t, rowOffset],
    );
}
