import { SimpleGrid } from '@mantine/core';
import { useMemo } from 'react';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';

interface ActivityLogStatsProps {
    locale: string;
    totalLogs: number;
    successLogs: number;
    failedLogs: number;
    securityLogs: number;
}

export default function ActivityLogStats({
    locale,
    totalLogs,
    successLogs,
    failedLogs,
    securityLogs,
}: ActivityLogStatsProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    return (
        <SimpleGrid cols={{ base: 1, sm: 2, lg: 4 }}>
            <StatCard
                label={t('activityLog.stats.total')}
                value={numberFormat.format(totalLogs)}
            />
            <StatCard
                label={t('activityLog.stats.success')}
                value={numberFormat.format(successLogs)}
                color="green"
            />
            <StatCard
                label={t('activityLog.stats.failed')}
                value={numberFormat.format(failedLogs)}
                color="red"
            />
            <StatCard
                label={t('activityLog.stats.securityEvents')}
                value={numberFormat.format(securityLogs)}
                color="orange"
            />
        </SimpleGrid>
    );
}
