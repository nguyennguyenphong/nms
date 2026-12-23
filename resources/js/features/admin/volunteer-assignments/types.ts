import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface VolunteerAssignmentItem extends BaseResourceRecord {
    slug: string | null;
    team_id: string;
    team_name: string | null;
    event_id: string | null;
    event_title: string | null;
    buddhist_id: string;
    buddhist_name: string | null;
    dharma_name: string | null;
    task_description: string;
    shift_start: string | null;
    shift_end: string | null;
    shift_start_input: string;
    shift_end_input: string;
    status: string;
    created_by: string | null;
    updated_by: string | null;
    created_at: string | null;
    updated_at: string | null;
    urls: {
        show: string;
        delete: string;
    };
}

export interface VolunteerAssignmentStatsData {
    total: number;
    active: number;
    completed: number;
    cancelled: number;
}

export interface VolunteerAssignmentIndexProps {
    items: ResourcePaginatedData<VolunteerAssignmentItem>;
    filters: BaseResourceFilters;
    stats: VolunteerAssignmentStatsData;
    urls: {
        index: string;
        create: string;
    };
}

export interface VolunteerAssignmentCreateProps {
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
        selectOptions: string;
    };
}

export interface VolunteerAssignmentShowProps {
    item: VolunteerAssignmentItem;
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    statusOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        selectOptions: string;
        deleteConfirmation?: string | null;
    };
}
