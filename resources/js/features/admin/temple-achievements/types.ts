import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleAchievementItem extends BaseResourceRecord {
    achievement_icon: string | number | boolean | null;
    achievement_icon_color: string | number | boolean | null;
    achievement_image: string | number | boolean | null;
    achievement_name: string | number | boolean | null;
    display_order: number | null;
    is_active: boolean;
    slug: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleAchievementIndexProps {
    items: ResourcePaginatedData<TempleAchievementItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        active: number;
        inactive: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleAchievementCreateProps {

    urls: {
        index: string;
        store: string;
    };
}

export interface TempleAchievementShowProps {
    item: TempleAchievementItem;

    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleAchievementDeleteProps {
    item: TempleAchievementItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
