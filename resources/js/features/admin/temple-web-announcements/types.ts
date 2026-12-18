import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleWebAnnouncementItem extends BaseResourceRecord {
    content: string | number | boolean | null;
    is_pinned: boolean;
    priority: string | number | boolean | null;
    publish_end: string | number | boolean | null;
    publish_start: string | number | boolean | null;
    slug: string | number | boolean | null;
    status: string | number | boolean | null;
    summary: string | number | boolean | null;
    title: string | number | boolean | null;
    view_count: number | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleWebAnnouncementIndexProps {
    items: ResourcePaginatedData<TempleWebAnnouncementItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        published: number;
        pinned: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleWebAnnouncementCreateProps {
    priorityOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleWebAnnouncementShowProps {
    item: TempleWebAnnouncementItem;
    priorityOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleWebAnnouncementDeleteProps {
    item: TempleWebAnnouncementItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
