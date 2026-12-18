import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleTagItem extends BaseResourceRecord {
    created_by_name: string | number | boolean | null;
    name: string | number | boolean | null;
    slug: string | number | boolean | null;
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
