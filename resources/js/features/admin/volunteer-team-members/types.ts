import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface VolunteerTeamMemberItem extends BaseResourceRecord {
    buddhist_id: string | number | boolean | null;
    buddhist_name: string | number | boolean | null;
    is_active: boolean;
    joined_at: string | number | boolean | null;
    joined_at_formatted: string | number | boolean | null;
    left_at: string | number | boolean | null;
    left_at_formatted: string | number | boolean | null;
    team_id: string | number | boolean | null;
    team_name: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerTeamMemberIndexProps {
    items: ResourcePaginatedData<VolunteerTeamMemberItem>;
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

export interface VolunteerTeamMemberCreateProps {
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface VolunteerTeamMemberShowProps {
    item: VolunteerTeamMemberItem;
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerTeamMemberDeleteProps {
    item: VolunteerTeamMemberItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
