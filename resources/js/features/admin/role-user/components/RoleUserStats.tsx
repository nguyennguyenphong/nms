import { SimpleGrid } from '@mantine/core';
import { useSystemFormat } from '@/shared/utils/systemFormat';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';

interface RoleUserStatsProps {
    locale: string;
    totalAssignments: number;
    activeAssignments: number;
    revokedAssignments: number;
}

export default function RoleUserStats({
    locale: _locale,
    totalAssignments,
    activeAssignments,
    revokedAssignments,
}: RoleUserStatsProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();

    return (
        <SimpleGrid cols={{ base: 1, sm: 3 }}>
            <StatCard
                label={t('roleUser.stats.total')}
                value={numberFormat.format(totalAssignments)}
            />
            <StatCard
                label={t('roleUser.stats.active')}
                value={numberFormat.format(activeAssignments)}
                color="green"
            />
            <StatCard
                label={t('roleUser.stats.revoked')}
                value={numberFormat.format(revokedAssignments)}
                color="orange"
            />
        </SimpleGrid>
    );
}
