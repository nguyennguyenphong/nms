import { SimpleGrid } from '@mantine/core';
import { useMemo } from 'react';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';

interface PermissionRoleStatsProps {
    locale: string;
    totalAssignments: number;
    activeAssignments: number;
    inactiveAssignments: number;
}

export default function PermissionRoleStats({
    locale,
    totalAssignments,
    activeAssignments,
    inactiveAssignments,
}: PermissionRoleStatsProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    return (
        <SimpleGrid cols={{ base: 1, sm: 3 }}>
            <StatCard
                label={t('permissionRole.stats.total')}
                value={numberFormat.format(totalAssignments)}
            />
            <StatCard
                label={t('permissionRole.stats.active')}
                value={numberFormat.format(activeAssignments)}
                color="green"
            />
            <StatCard
                label={t('permissionRole.stats.inactive')}
                value={numberFormat.format(inactiveAssignments)}
                color="gray"
            />
        </SimpleGrid>
    );
}
