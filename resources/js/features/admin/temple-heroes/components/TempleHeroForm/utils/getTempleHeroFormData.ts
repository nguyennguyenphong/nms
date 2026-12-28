import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import type { TempleHeroItem } from '@/features/admin/temple-heroes/types';

export function getTempleHeroFormData(
    item?: TempleHeroItem,
): TempleHeroFormValues {
    return {
        title: item?.title != null ? String(item.title) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        menu_id: item?.menu_id != null ? String(item.menu_id) : '',
        hero_mode: item?.hero_mode ?? 'image_text',
        display_type: item?.display_type != null ? Number(item.display_type) : 1,
        description: item?.description ?? '',
        background_image: item?.background_image ?? null,
        remove_background_image: false,
        background_color: item?.background_color ?? '#7c2d12',
        text_color: item?.text_color ?? '#ffffff',
        cta_text: item?.cta_text ?? '',
        cta_link: item?.cta_link ?? '',
        overlay_opacity: item?.overlay_opacity ?? 40,
        marquee_speed: item?.marquee_speed ?? 30,
        autoplay_interval: item?.autoplay_interval ?? 5000,
        display_order: item?.display_order ?? 0,
        source_type: item?.source_type != null ? String(item.source_type) : 'manual',
        source_limit: item?.source_limit != null ? Number(item.source_limit) : 5,
        items: Array.isArray(item?.items) ? item.items : [],
        is_active: item ? Boolean(item.is_active) : true,
    };
}
