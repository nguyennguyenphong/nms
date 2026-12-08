import { useMemo } from 'react';

import type { DharmaVoice } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseDharmaVoiceColumnsProps {
    rowOffset?: number;
}

export default function useDharmaVoiceColumns({
    rowOffset = 0,
}: UseDharmaVoiceColumnsProps = {}): DataTableColumn<DharmaVoice>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('dharmaVoice.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_voice, index) => rowOffset + index + 1,
            },
            {
                accessor: 'title',
                title: t('dharmaVoice.title'),
                sortable: true,
                toggleable: false,
                render: (voice) => voice.title,
            },
        ],
        [t, rowOffset],
    );
}
