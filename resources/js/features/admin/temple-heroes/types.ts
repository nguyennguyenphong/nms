import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleHeroSlideItem {
    title: string;
    subtitle: string;
    image: string;
    link: string;
}

export interface TempleHeroItem extends BaseResourceRecord {
    background_color: string | null;
    background_image: string | null;
    description: string | null;
    display_type: number | null;
    hero_mode: string;
    cta_text: string | null;
    cta_link: string | null;
    overlay_opacity: number;
    marquee_speed: number;
    autoplay_interval: number;
    display_order: number;
    items: TempleHeroSlideItem[];
    is_active: boolean;
    menu_id: string | number | boolean | null;
    menu_name?: string | null;
    slug: string | number | boolean | null;
    source_limit: number | null;
    source_type: string | number | boolean | null;
    text_color: string | null;
    title: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleHeroIndexProps {
    items: ResourcePaginatedData<TempleHeroItem>;
    filters: BaseResourceFilters;
    stats?: {
        total: number;
        active: number;
        inactive: number;
        deleted: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleHeroCreateProps {
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    sourceTypeOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleHeroShowProps {
    item: TempleHeroItem;
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    sourceTypeOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleHeroDeleteProps {
    item: TempleHeroItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
