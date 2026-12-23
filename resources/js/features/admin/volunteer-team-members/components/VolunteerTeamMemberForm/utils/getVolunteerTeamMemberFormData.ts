import type { VolunteerTeamMemberFormData } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import type { VolunteerTeamMemberItem } from '@/features/admin/volunteer-team-members/types';

export function getVolunteerTeamMemberFormData(
    item?: VolunteerTeamMemberItem,
): VolunteerTeamMemberFormData {
    return {
        team_id: item?.team_id ?? '',
        buddhist_id: item?.buddhist_id ?? '',
        joined_at:
            item?.joined_at_input ?? new Date().toISOString().slice(0, 10),
        left_at: item?.left_at_input ?? '',
        is_active: item ? Boolean(item.is_active) : true,
    };
}
