import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { TempleHeroItem } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';

export default function useHeroAdditionalColumns(): DataTableColumn<TempleHeroItem>[] {
    const { t } = useTranslation();

    const heroModeLabels: Record<string, string> = {
        image_text: t('templeHeroes.heroModes.image_text'),
        color_text: t('templeHeroes.heroModes.color_text'),
        marquee_text: t('templeHeroes.heroModes.marquee_text'),
        marquee_image: t('templeHeroes.heroModes.marquee_image'),
        marquee_mixed: t('templeHeroes.heroModes.marquee_mixed'),
        carousel: t('templeHeroes.heroModes.carousel'),
    };

    const sourceTypeLabels: Record<string, string> = {
        manual: t('templeHeroes.sourceTypes.manual'),
        latest_news: t('templeHeroes.sourceTypes.latest_news'),
        upcoming_event: t('templeHeroes.sourceTypes.upcoming_event'),
        featured_retreat: t('templeHeroes.sourceTypes.featured_retreat'),
        latest_dharma_voice: t('templeHeroes.sourceTypes.latest_dharma_voice'),
        featured_scripture: t('templeHeroes.sourceTypes.featured_scripture'),
        featured_gallery: t('templeHeroes.sourceTypes.featured_gallery'),
        latest_announcement: t('templeHeroes.sourceTypes.latest_announcement'),
        monastic_list: t('templeHeroes.sourceTypes.monastic_list'),
        charity_activity: t('templeHeroes.sourceTypes.charity_activity'),
    };

    return [
        {
            accessor: 'hero_mode',
            title: t('templeHeroes.heroMode'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge variant="light" color="indigo">
                    {heroModeLabels[record.hero_mode] ?? record.hero_mode}
                </Badge>
            ),
        },
        {
            accessor: 'menu_name',
            title: t('templeHeroes.menu'),
            toggleable: true,
            render: (record) => record.menu_name || t('templeHeroes.menuAll'),
        },
        {
            accessor: 'source_type',
            title: t('templeHeroes.sourceType'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => {
                const key = String(record.source_type ?? 'manual');
                return (
                    <Badge variant="light">
                        {sourceTypeLabels[key] ?? key}
                    </Badge>
                );
            },
        },
        {
            accessor: 'display_order',
            title: t('templeHeroes.displayOrderShort'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.display_order ?? 0),
        },
        {
            accessor: 'slug',
            title: t('templeHeroes.slug'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.slug ?? '-'),
        },
        {
            accessor: 'source_limit',
            title: t('templeHeroes.sourceLimit'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.source_limit ?? 5),
        },
    ];
}
