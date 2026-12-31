import { useMemo } from 'react';

import type { DharmaVoice } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useDharmaVoiceColumns(): DataTableColumn<DharmaVoice>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'title',
                title: t('dharmaVoice.title'),
                sortable: true,
                toggleable: false,
                render: (voice) => voice.title,
            },
        ],
        [t],
    );
}
