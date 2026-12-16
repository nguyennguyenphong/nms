import { SimpleGrid } from '@mantine/core';
import { useMemo } from 'react';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';

interface PermissionStatsProps {
    locale: string;
    totalPermissions: number;
    activePermissions: number;
    inactivePermissions: number;
}

export default function PermissionStats({
    locale,
    totalPermissions,
    activePermissions,
    inactivePermissions,
}: PermissionStatsProps) {
    const { t } = useTranslation();
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

    return (
        <SimpleGrid cols={{ base: 1, sm: 3 }}>
            <StatCard
                label={t('permission.stats.total')}
                value={numberFormat.format(totalPermissions)}
            />
            <StatCard
                label={t('permission.stats.active')}
                value={numberFormat.format(activePermissions)}
                color="green"
            />
            <StatCard
                label={t('permission.stats.inactive')}
                value={numberFormat.format(inactivePermissions)}
                color="gray"
            />
        </SimpleGrid>
    );
}
