import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type { ResourcePaginatedData } from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface VolunteerTeamMemberItem {
    id: number;
    team_id: string;
    team_name: string | null;
    buddhist_id: string;
    buddhist_name: string | null;
    dharma_name: string | null;
    joined_at: string | null;
    left_at: string | null;
    joined_at_input: string;
    left_at_input: string;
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

export interface VolunteerTeamMemberStatsData {
    total: number;
    active: number;
    inactive: number;
    left: number;
}

export interface VolunteerTeamMemberIndexProps {
    items: ResourcePaginatedData<VolunteerTeamMemberItem>;
    filters: BaseResourceFilters;
    stats: VolunteerTeamMemberStatsData;
    urls: {
        index: string;
        create: string;
        exportExcel?: string;
    };
}

export interface VolunteerTeamMemberCreateProps {
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
        selectOptions: string;
    };
}

export interface VolunteerTeamMemberShowProps {
    item: VolunteerTeamMemberItem;
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        selectOptions: string;
        deleteConfirmation: string;
    };
}
