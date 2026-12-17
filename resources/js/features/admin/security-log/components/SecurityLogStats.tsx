import { SimpleGrid } from '@mantine/core';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';

interface SecurityLogStatsProps {
    locale: string;
    totalLogs: number;
    successLogs: number;
    failedLogs: number;
    suspiciousLogs: number;
}

export default function SecurityLogStats({
    locale: _locale,
    totalLogs,
    successLogs,
    failedLogs,
    suspiciousLogs,
}: SecurityLogStatsProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    return (
        <SimpleGrid cols={{ base: 1, sm: 2, lg: 4 }}>
            <StatCard
                label={t('securityLog.stats.total')}
                value={numberFormat.format(totalLogs)}
            />
            <StatCard
                label={t('securityLog.stats.success')}
                value={numberFormat.format(successLogs)}
                color="green"
            />
            <StatCard
                label={t('securityLog.stats.failed')}
                value={numberFormat.format(failedLogs)}
                color="red"
            />
            <StatCard
                label={t('securityLog.stats.suspicious')}
                value={numberFormat.format(suspiciousLogs)}
                color="orange"
            />
        </SimpleGrid>
    );
}
