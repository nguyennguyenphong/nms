import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleScriptureCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleScriptureCategoryStats({
    locale,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleScriptureCategoryStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeScriptureCategory.totalCategories')}
                value={totalCategories}
                color="blue"
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeScriptureCategory.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeScriptureCategory.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('templeScriptureCategory.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
