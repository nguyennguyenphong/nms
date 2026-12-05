import { SimpleGrid } from '@mantine/core';

import { Icon } from '@/shared/ui/icons/Icon';
import StatCard from '@/shared/ui/data-display/StatCard';
import { useTranslation } from "@/shared/i18n";

interface TempleEventCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleEventCategoryStats({
    locale,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleEventCategoryStatsProps) {
    const { t } = useTranslation();
    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t("templeEventCategory.totalCategories")}
                value={totalCategories}
                color="blue"
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t("templeEventCategory.activeCount")}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t("templeEventCategory.hiddenCount")}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t("templeEventCategory.deletedCount")}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
