import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface VolunteerTeamItem extends BaseResourceRecord {
    description: string | number | boolean | null;
    is_active: boolean;
    leader_id: string | number | boolean | null;
    leader_name: string | number | boolean | null;
    slug: string | number | boolean | null;
    team_name: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerTeamIndexProps {
    items: ResourcePaginatedData<VolunteerTeamItem>;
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

export interface VolunteerTeamCreateProps {
    leaderOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface VolunteerTeamShowProps {
    item: VolunteerTeamItem;
    leaderOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerTeamDeleteProps {
    item: VolunteerTeamItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
