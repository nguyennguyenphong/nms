import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface TempleTagItem extends BaseResourceRecord {
    name: string;
    slug: string;
    usage_count: number;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleTagIndexProps {
    items: ResourcePaginatedData<TempleTagItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        inUse: number;
        unused: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleTagCreateProps {
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleTagShowProps {
    item: TempleTagItem;
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleTagDeleteProps {
    item: TempleTagItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
