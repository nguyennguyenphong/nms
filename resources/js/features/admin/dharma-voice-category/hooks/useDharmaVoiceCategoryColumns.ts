import { useMemo } from 'react';

import type { DharmaVoiceCategory } from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseDharmaVoiceCategoryColumnsProps {
    rowOffset?: number;
}

export default function useDharmaVoiceCategoryColumns({
    rowOffset = 0,
}: UseDharmaVoiceCategoryColumnsProps = {}): DataTableColumn<DharmaVoiceCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('dharmaVoiceCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'dharma_category_name',
                title: t('dharmaVoiceCategory.dharmaVoiceCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.dharma_category_name,
            },
        ],
        [t, rowOffset],
    );
}
