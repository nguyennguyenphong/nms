import type {
    SelectOption,
    TempleHeroItem,
    TempleHeroSlideItem,
} from '@/features/admin/temple-heroes/types';

export interface TempleHeroFormValues {
    title: string;
    slug: string;
    menu_id: string;
    hero_mode: string;
    display_type: number;
    description: string;
    background_image: File | string | null;
    remove_background_image: boolean;
    background_color: string;
    text_color: string;
    cta_text: string;
    cta_link: string;
    overlay_opacity: number;
    marquee_speed: number;
    autoplay_interval: number;
    display_order: number;
    source_type: string;
    source_limit: number;
    items: TempleHeroSlideItem[];
    is_active: boolean;
}

export interface TempleHeroFormProps {
    item?: TempleHeroItem;
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    sourceTypeOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
