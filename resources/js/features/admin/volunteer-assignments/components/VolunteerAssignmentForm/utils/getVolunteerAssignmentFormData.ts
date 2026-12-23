import type { VolunteerAssignmentFormData } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import type { VolunteerAssignmentItem } from '@/features/admin/volunteer-assignments/types';

export function getVolunteerAssignmentFormData(
    item?: VolunteerAssignmentItem,
): VolunteerAssignmentFormData {
    return {
        slug: item?.slug ?? '',
        team_id: item?.team_id ? String(item.team_id) : '',
        event_id: item?.event_id ? String(item.event_id) : '',
        buddhist_id: item?.buddhist_id ? String(item.buddhist_id) : '',
        task_description: item?.task_description ?? '',
        shift_start: item?.shift_start_input ?? '',
        shift_end: item?.shift_end_input ?? '',
        status: item?.status ?? 'assigned',
    };
}
