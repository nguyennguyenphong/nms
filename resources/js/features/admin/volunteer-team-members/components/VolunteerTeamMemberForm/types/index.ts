import type {
    SelectOption,
    VolunteerTeamMemberItem,
} from '@/features/admin/volunteer-team-members/types';

export interface VolunteerTeamMemberFormData {
    team_id: string;
    buddhist_id: string;
    joined_at: string;
    left_at: string;
    is_active: boolean;
}

export interface VolunteerTeamMemberFormProps {
    item?: VolunteerTeamMemberItem;
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    selectOptionsUrl: string;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export interface MemberSectionProps {
    data: VolunteerTeamMemberFormData;
    errors: Partial<Record<keyof VolunteerTeamMemberFormData, string>>;
    onChange: <K extends keyof VolunteerTeamMemberFormData>(
        field: K,
        value: VolunteerTeamMemberFormData[K],
    ) => void;
}
