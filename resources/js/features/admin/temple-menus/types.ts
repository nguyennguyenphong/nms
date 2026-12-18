import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleMenuItem extends BaseResourceRecord {
    display_order: number | null;
    guard_name: string | number | boolean | null;
    icon: string | number | boolean | null;
    is_active: boolean;
    link: string | number | boolean | null;
    parent_id: string | number | boolean | null;
    parent_title: string | number | boolean | null;
    slug: string | number | boolean | null;
    target: string | number | boolean | null;
    title: string | number | boolean | null;
    title_en: string | number | boolean | null;
    title_vi: string | number | boolean | null;
    title_zh: string | number | boolean | null;
    type: string | number | boolean | null;
    visibility: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleMenuIndexProps {
    items: ResourcePaginatedData<TempleMenuItem>;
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

export interface TempleMenuCreateProps {
    guardOptions: SelectOption[];
    visibilityOptions: SelectOption[];
    typeOptions: SelectOption[];
    targetOptions: SelectOption[];
    parentOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleMenuShowProps {
    item: TempleMenuItem;
    guardOptions: SelectOption[];
    visibilityOptions: SelectOption[];
    typeOptions: SelectOption[];
    targetOptions: SelectOption[];
    parentOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleMenuDeleteProps {
    item: TempleMenuItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
