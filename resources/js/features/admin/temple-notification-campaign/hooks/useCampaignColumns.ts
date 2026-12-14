import { useMemo } from 'react';

import type { TempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseCampaignColumnsProps {
    rowOffset?: number;
}

export default function useCampaignColumns({
    rowOffset = 0,
}: UseCampaignColumnsProps = {}): DataTableColumn<TempleNotificationCampaign>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNotificationCampaign.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_campaign, index) => rowOffset + index + 1,
            },
            {
                accessor: 'title',
                title: t('templeNotificationCampaign.title'),
                sortable: true,
                toggleable: false,
                render: (campaign) => campaign.title,
            },
        ],
        [t, rowOffset],
    );
}
