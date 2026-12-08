import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface DharmaVoiceCategoryStatsProps {
    locale: string;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function DharmaVoiceCategoryStats({
    locale,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeleted,
}: DharmaVoiceCategoryStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('dharmaVoiceCategory.totalCategories')}
                value={totalCategories}
                color="blue"
                icon={<Icon name="category" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoiceCategory.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoiceCategory.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoiceCategory.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
