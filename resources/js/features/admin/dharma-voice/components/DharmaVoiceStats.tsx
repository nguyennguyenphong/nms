import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface DharmaVoiceStatsProps {
    locale: string;
    totalVoices: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function DharmaVoiceStats({
    locale,
    totalVoices,
    totalActive,
    totalHidden,
    totalDeleted,
}: DharmaVoiceStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('dharmaVoice.totalVoices')}
                value={totalVoices}
                color="blue"
                icon={<Icon name="activity" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoice.activeCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoice.hiddenCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
                locale={locale}
            />
            <StatCard
                label={t('dharmaVoice.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
                locale={locale}
            />
        </SimpleGrid>
    );
}
