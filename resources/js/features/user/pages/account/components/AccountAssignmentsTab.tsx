import { MOCK_VOLUNTEER_ASSIGNMENTS } from '@/features/user/data/mockPortalData';
import type { ClientVolunteerAssignmentRecord } from '@/features/user/types';
import { DataTable, SectionCard, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

const COLUMNS: DataTableColumn<ClientVolunteerAssignmentRecord>[] = [
    { accessor: 'team_name', title: 'Ban Phụng sự' },
    { accessor: 'role_title', title: 'Nhiệm vụ' },
    { accessor: 'event_name', title: 'Sự kiện / Khóa tu' },
    { accessor: 'shift_time', title: 'Ca trực' },
    { accessor: 'location', title: 'Khu vực' },
    {
        accessor: 'status',
        title: 'Trạng thái',
        render: (row) => (
            <StatusBadge
                status={row.status}
                labels={{ [row.status]: row.status_label }}
            />
        ),
    },
];

export default function AccountAssignmentsTab() {
    return (
        <SectionCard title="Lịch Phân công Ban Phụng sự">
            <DataTable
                columns={COLUMNS}
                records={MOCK_VOLUNTEER_ASSIGNMENTS}
                idAccessor="id"
                emptyTitle="Chưa có lịch phân công"
            />
        </SectionCard>
    );
}
