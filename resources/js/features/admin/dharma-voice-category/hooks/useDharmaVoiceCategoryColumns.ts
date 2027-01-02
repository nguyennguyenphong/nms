import { useMemo } from 'react';

import type { DharmaVoiceCategory } from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useDharmaVoiceCategoryColumns(): DataTableColumn<DharmaVoiceCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'dharma_category_name',
                title: t('dharmaVoiceCategory.dharmaVoiceCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.dharma_category_name,
            },
        ],
        [t],
    );
}
