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
    buddhist_id: string | number | boolean | null;
    buddhist_name: string | number | boolean | null;
    event_id: string | number | boolean | null;
    event_title: string | number | boolean | null;
    shift_end: string | number | boolean | null;
    shift_start: string | number | boolean | null;
    slug: string | number | boolean | null;
    status: string | number | boolean | null;
    task_description: string | number | boolean | null;
    team_id: string | number | boolean | null;
    team_name: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerAssignmentIndexProps {
    items: ResourcePaginatedData<VolunteerAssignmentItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        completed: number;
        pending: number;
    };
    urls: {
        index: string;
        create?: string | null;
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
        deleteConfirmation?: string | null;
    };
}

export interface VolunteerAssignmentDeleteProps {
    item: VolunteerAssignmentItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
