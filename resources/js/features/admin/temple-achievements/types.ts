import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface TempleAchievementItem extends BaseResourceRecord {
    achievement_name: string;
    slug: string;
    achievement_image: string | null;
    achievement_icon: string | null;
    achievement_icon_color: string | null;
    display_order: number;
    is_active: boolean;
    created_by_name: string | null;
    updated_by_name: string | null;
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
