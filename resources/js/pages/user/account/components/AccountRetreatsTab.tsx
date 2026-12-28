import { MOCK_MY_RETREATS } from '@/features/user/data/mockPortalData';
import { DataTable, SectionCard, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface MyRetreatRow {
    id: number;
    code: string;
    retreat_name: string;
    date: string;
    location: string;
    fee_label: string;
    status: string;
    status_label: string;
}

const COLUMNS: DataTableColumn<MyRetreatRow>[] = [
    { accessor: 'code', title: 'Mã đăng ký' },
    { accessor: 'retreat_name', title: 'Tên Khóa tu' },
    { accessor: 'date', title: 'Thời gian' },
    { accessor: 'location', title: 'Địa điểm' },
    { accessor: 'fee_label', title: 'Chi phí' },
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

export default function AccountRetreatsTab() {
    return (
        <SectionCard title="Danh sách Khóa tu Đã đăng ký">
            <DataTable
                columns={COLUMNS}
                records={MOCK_MY_RETREATS}
                idAccessor="id"
                emptyTitle="Chưa có khóa tu nào"
            />
        </SectionCard>
    );
}
