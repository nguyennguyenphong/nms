import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type { ResourcePaginatedData } from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface VolunteerTeamItem {
    id: number;
    team_name: string;
    slug: string;
    description: string | null;
    leader_id: string | null;
    leader_name: string | null;
    members_count: number;
    is_active: boolean;
    created_by: string | null;
    updated_by: string | null;
    created_at: string | null;
    updated_at: string | null;
    urls: {
        show: string;
        delete: string;
    };
}

export interface VolunteerTeamStatsData {
    total: number;
    active: number;
    inactive: number;
    deleted: number;
}

export interface VolunteerTeamIndexProps {
    items: ResourcePaginatedData<VolunteerTeamItem>;
    filters: BaseResourceFilters;
    stats: VolunteerTeamStatsData;
    urls: {
        index: string;
        create: string;
    };
}

export interface VolunteerTeamCreateProps {
    leaderOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
        leaderOptions: string;
    };
}

export interface VolunteerTeamShowProps {
    item: VolunteerTeamItem;
    leaderOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        leaderOptions: string;
        deleteConfirmation: string;
    };
}
