import type {
    SelectOption,
    VolunteerAssignmentItem,
} from '@/features/admin/volunteer-assignments/types';

export type VolunteerAssignmentFormData = {
    slug: string;
    team_id: string;
    event_id: string;
    buddhist_id: string;
    task_description: string;
    shift_start: string;
    shift_end: string;
    status: string;
};

export type VolunteerAssignmentFormErrors = Partial<
    Record<keyof VolunteerAssignmentFormData, string>
>;

export type VolunteerAssignmentFieldChangeHandler = <
    K extends keyof VolunteerAssignmentFormData,
>(
    field: K,
    value: VolunteerAssignmentFormData[K],
) => void;

export interface AssignmentSectionProps {
    data: VolunteerAssignmentFormData;
    errors: VolunteerAssignmentFormErrors;
    onChange: VolunteerAssignmentFieldChangeHandler;
}

export interface VolunteerAssignmentFormProps {
    item?: VolunteerAssignmentItem;
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    statusOptions: SelectOption[];
    selectOptionsUrl: string;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
