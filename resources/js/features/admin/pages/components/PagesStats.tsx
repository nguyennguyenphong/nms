import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface PagesStatsProps {
    totalPages: number;
    activePages: number;
    systemPages: number;
    customPages: number;
}

export default function PagesStats({
    totalPages,
    activePages,
    systemPages,
    customPages,
}: PagesStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('pages.stats.total')}
                value={totalPages}
                color="blue"
                icon={<Icon name="fileText" size={20} />}
            />
            <StatCard
                label={t('pages.stats.active')}
                value={activePages}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('pages.stats.system')}
                value={systemPages}
                color="indigo"
                icon={<Icon name="shield" size={20} />}
            />
            <StatCard
                label={t('pages.stats.custom')}
                value={customPages}
                color="teal"
                icon={<Icon name="fileCheck" size={20} />}
            />
        </SimpleGrid>
    );
}
