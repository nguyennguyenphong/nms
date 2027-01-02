import { MOCK_DONATIONS } from '@/features/user/data/mockPortalData';
import type { ClientDonationRecord } from '@/features/user/types';
import { DataTable, SectionCard, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

const COLUMNS: DataTableColumn<ClientDonationRecord>[] = [
    { accessor: 'receipt_code', title: 'Mã biên nhận' },
    { accessor: 'fund_name', title: 'Quỹ tiếp nhận' },
    {
        accessor: 'amount',
        title: 'Số tiền',
        textAlign: 'right',
        render: (row) => `${row.amount.toLocaleString('vi-VN')} đ`,
    },
    { accessor: 'payment_method_label', title: 'Hình thức' },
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
    { accessor: 'confirmed_at', title: 'Ngày ghi nhận' },
];

export default function AccountDonationsTab() {
    return (
        <SectionCard title="Lịch sử Phát tâm Cúng dường">
            <DataTable
                columns={COLUMNS}
                records={MOCK_DONATIONS.slice(0, 2)}
                idAccessor="id"
                emptyTitle="Chưa có lịch sử cúng dường"
            />
        </SectionCard>
    );
}
