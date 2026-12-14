import { SimpleGrid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleGalleryStatsProps {
    totalGalleries: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
}

export default function TempleGalleryStats({
    totalGalleries,
    totalActive,
    totalHidden,
    totalDeleted,
}: TempleGalleryStatsProps) {
    const { t } = useTranslation();

    return (
        <SimpleGrid cols={{ base: 1, xs: 2, xl: 4 }} spacing="md">
            <StatCard
                label={t('templeGallery.totalGalleries')}
                value={totalGalleries}
                color="blue"
                icon={<Icon name="photo" size={20} />}
            />
            <StatCard
                label={t('templeGallery.publishedCount')}
                value={totalActive}
                color="green"
                icon={<Icon name="eye" size={20} />}
            />
            <StatCard
                label={t('templeGallery.draftCount')}
                value={totalHidden}
                color="gray"
                icon={<Icon name="eyeOff" size={20} />}
            />
            <StatCard
                label={t('templeGallery.deletedCount')}
                value={totalDeleted}
                color="red"
                icon={<Icon name="trash" size={20} />}
            />
        </SimpleGrid>
    );
}
