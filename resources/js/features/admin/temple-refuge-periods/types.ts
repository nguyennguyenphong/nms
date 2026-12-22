import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface TempleRefugePeriodRecord extends BaseResourceRecord {
    title: string;
    slug: string;
    ceremony_date: string | null;
    ceremony_date_formatted?: string | null;
    registration_start_at: string | null;
    registration_end_at: string | null;
    max_participants: number | null;
    registered_count: number;
    remaining_slots: number | null;
    refuge_master: string | null;
    location: string | null;
    description: string | null;
    is_open: boolean;
    is_active: boolean;
    created_at: string | null;
    updated_at: string | null;
    created_by_name?: string | null;
    updated_by_name?: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleRefugePeriodIndexProps {
    items: ResourcePaginatedData<TempleRefugePeriodRecord>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        open: number;
        active: number;
    };
    publicRegisterUrl: string;
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface TempleRefugePeriodCreateProps {
    urls: {
        index: string;
        store: string;
    };
}

export interface TempleRefugePeriodShowProps {
    item: TempleRefugePeriodRecord;
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface TempleRefugePeriodDeleteProps {
    item: TempleRefugePeriodRecord;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
