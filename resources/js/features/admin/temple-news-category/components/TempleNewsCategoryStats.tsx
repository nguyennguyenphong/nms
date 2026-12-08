import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleNewsCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleNewsCategoryStats({
    locale,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleNewsCategoryStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeNewsCategory.totalCategories')}
                value={totalCategories}
                color="blue"
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeNewsCategory.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeNewsCategory.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeNewsCategory.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
