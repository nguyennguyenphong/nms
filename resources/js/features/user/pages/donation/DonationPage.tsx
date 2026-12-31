import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

import ClientDonationModal from '@/features/user/components/ClientDonationModal';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientBadge,
    ClientButton,
    ClientProgress,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_CHARITY_ACTIVITIES,
    MOCK_DONATION_FUNDS,
    MOCK_DONATIONS,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import type { ClientDonationRecord } from '@/features/user/types';
import {
    AppGroup,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    DataTable,
    OptimizedImage,
    SectionCard,
    StatCard,
    StatusBadge,
} from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function DonationView() {
    const [modalOpen, setModalOpen] = useState(false);
    const [selectedFundId, setSelectedFundId] = useState<number | undefined>();
    const [search, setSearch] = useState('');
    const [page, setPage] = useState(1);
    const [recordsPerPage, setRecordsPerPage] = useState(10);

    const filteredDonations = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_DONATIONS.filter(
            (d) =>
                !q ||
                d.donor_name.toLowerCase().includes(q) ||
                d.receipt_code.toLowerCase().includes(q) ||
                d.fund_name.toLowerCase().includes(q),
        );
    }, [search]);

    const paginatedDonations = useMemo(() => {
        const start = (page - 1) * recordsPerPage;
        return filteredDonations.slice(start, start + recordsPerPage);
    }, [filteredDonations, page, recordsPerPage]);

    const columns: DataTableColumn<ClientDonationRecord>[] = [
        {
            accessor: 'receipt_code',
            title: 'Mã biên nhận',
            render: (row) => (
                <AppText size="sm" fw={600} className="text-amber-900">
                    {row.receipt_code}
                </AppText>
            ),
        },
        {
            accessor: 'donor_name',
            title: 'Thí chủ / Pháp danh',
            render: (row) => (
                <div>
                    <AppText size="sm" fw={500}>
                        {row.donor_name}
                    </AppText>
                    {row.note && (
                        <AppText size="xs" c="dimmed">
                            {row.note}
                        </AppText>
                    )}
                </div>
            ),
        },
        {
            accessor: 'fund_name',
            title: 'Quỹ tiếp nhận',
        },
        {
            accessor: 'amount',
            title: 'Tịnh tài (VNĐ)',
            textAlign: 'right',
            render: (row) => (
                <AppText size="sm" fw={700} className="text-teal-800">
                    {row.amount.toLocaleString('vi-VN')} đ
                </AppText>
            ),
        },
        {
            accessor: 'payment_method_label',
            title: 'Hình thức',
        },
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
        {
            accessor: 'confirmed_at',
            title: 'Thời gian',
        },
    ];

    return (
        <>
            <Head title="Cúng dường & Từ thiện" />

            <ClientContainer>
                <AppStack gap="xl">
                    <ClientSectionHeader
                        eyebrow="Hộ trì Tam Bảo · Minh bạch Công đức"
                        title="Cúng dường & Hoạt động Từ thiện Xã hội"
                        description="Mọi khoản tịnh tài, tịnh vật phát tâm của quý Phật tử đều được ghi nhận công khai, minh bạch theo từng quỹ Phật sự."
                        rightSlot={
                            <ClientButton
                                variant="primary"
                                size="md"
                                leftIcon={<Icon name="heart" size={18} />}
                                onClick={() => {
                                    setSelectedFundId(undefined);
                                    setModalOpen(true);
                                }}
                            >
                                Phát tâm Cúng dường
                            </ClientButton>
                        }
                    />

                    <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
                        <StatCard
                            label="Tổng tịnh tài đã tiếp nhận"
                            value="725.500.000 đ"
                            icon={<Icon name="cash" size={20} />}
                            color="amber"
                        />
                        <StatCard
                            label="Lượt Phật tử phát tâm"
                            value="735 lượt"
                            icon={<Icon name="users" size={20} />}
                            color="teal"
                        />
                        <StatCard
                            label="Chương trình Từ thiện"
                            value={`${MOCK_CHARITY_ACTIVITIES.length} chương trình`}
                            icon={<Icon name="heart" size={20} />}
                            color="blue"
                        />
                    </AppSimpleGrid>

                    <section aria-label="Các quỹ công đức đang tiếp nhận">
                        <ClientSectionHeader
                            title="Các Quỹ Công đức Đang tiếp nhận"
                            description="Quý vị có thể chọn quỹ phù hợp với tâm nguyện phát tâm của mình."
                        />
                        <AppSimpleGrid cols={{ base: 1, md: 3 }} spacing="md">
                            {MOCK_DONATION_FUNDS.map((fund) => {
                                const pct = Math.min(
                                    100,
                                    Math.round(
                                        (fund.current_amount /
                                            fund.target_amount) *
                                            100,
                                    ),
                                );
                                return (
                                    <AppPaper
                                        key={fund.id}
                                        p="lg"
                                        radius="md"
                                        withBorder
                                        className="flex flex-col border-stone-200/90 bg-white"
                                    >
                                        <AppGroup
                                            justify="space-between"
                                            mb="xs"
                                        >
                                            <ClientBadge
                                                tone="teal"
                                                variant="light"
                                            >
                                                {fund.donors_count} lượt phát
                                                tâm
                                            </ClientBadge>
                                            <ClientBadge
                                                tone="amber"
                                                variant="light"
                                            >
                                                {pct}%
                                            </ClientBadge>
                                        </AppGroup>
                                        <AppTitle
                                            order={3}
                                            className="text-base font-bold text-stone-900"
                                        >
                                            {fund.fund_name}
                                        </AppTitle>
                                        <AppText
                                            size="sm"
                                            c="dimmed"
                                            className="mt-2 flex-1"
                                        >
                                            {fund.description}
                                        </AppText>
                                        <div className="mt-4">
                                            <AppGroup
                                                justify="space-between"
                                                mb={4}
                                            >
                                                <AppText
                                                    size="xs"
                                                    fw={700}
                                                    className="text-amber-900"
                                                >
                                                    {fund.current_amount.toLocaleString(
                                                        'vi-VN',
                                                    )}{' '}
                                                    đ
                                                </AppText>
                                                <AppText size="xs" c="dimmed">
                                                    /{' '}
                                                    {fund.target_amount.toLocaleString(
                                                        'vi-VN',
                                                    )}{' '}
                                                    đ
                                                </AppText>
                                            </AppGroup>
                                            <ClientProgress value={pct} />
                                        </div>
                                        <ClientButton
                                            variant="soft"
                                            fullWidth
                                            className="mt-4"
                                            onClick={() => {
                                                setSelectedFundId(fund.id);
                                                setModalOpen(true);
                                            }}
                                        >
                                            Ủng hộ Quỹ này
                                        </ClientButton>
                                    </AppPaper>
                                );
                            })}
                        </AppSimpleGrid>
                    </section>

                    <section aria-label="Hoạt động từ thiện xã hội tiêu biểu">
                        <ClientSectionHeader title="Hoạt động Từ thiện Xã hội Tiêu biểu" />
                        <AppSimpleGrid cols={{ base: 1, md: 2 }} spacing="md">
                            {MOCK_CHARITY_ACTIVITIES.map((act) => (
                                <AppPaper
                                    key={act.id}
                                    radius="md"
                                    withBorder
                                    className="overflow-hidden border-stone-200/90 bg-white"
                                >
                                    <div className="grid grid-cols-1 sm:grid-cols-12">
                                        <div className="sm:col-span-5">
                                            <OptimizedImage
                                                src={act.thumbnail}
                                                alt={act.title}
                                                width={480}
                                                height={320}
                                                className="h-48 w-full object-cover sm:h-full"
                                            />
                                        </div>
                                        <div className="p-4 sm:col-span-7">
                                            <AppGroup
                                                justify="space-between"
                                                mb="xs"
                                            >
                                                <ClientBadge
                                                    tone={
                                                        act.status ===
                                                        'completed'
                                                            ? 'teal'
                                                            : 'amber'
                                                    }
                                                    variant="light"
                                                >
                                                    {act.status_label}
                                                </ClientBadge>
                                                <AppText size="xs" c="dimmed">
                                                    {act.event_date}
                                                </AppText>
                                            </AppGroup>
                                            <AppTitle
                                                order={3}
                                                className="text-base font-bold"
                                            >
                                                {act.title}
                                            </AppTitle>
                                            <AppText
                                                size="xs"
                                                c="dimmed"
                                                mt={4}
                                            >
                                                Địa điểm: {act.location} · Đối
                                                tượng: {act.beneficiaries}
                                            </AppText>
                                            <AppText
                                                size="sm"
                                                mt="xs"
                                                className="text-stone-700"
                                            >
                                                {act.summary}
                                            </AppText>
                                        </div>
                                    </div>
                                </AppPaper>
                            ))}
                        </AppSimpleGrid>
                    </section>

                    <SectionCard
                        title="Sổ Công đức Điện tử Công khai"
                        description="Tra cứu các khoản cúng dường đã được hệ thống tự viện tiếp nhận và đối soát."
                    >
                        <DataTable
                            columns={columns}
                            records={paginatedDonations}
                            idAccessor="id"
                            emptyTitle="Chưa có dữ liệu công đức phù hợp"
                            emptyDescription="Vui lòng thử lại với mã biên nhận hoặc tên khác."
                            search={{
                                label: 'Tra cứu',
                                buttonLabel: 'Tìm',
                                value: search,
                                onChange: (val) => {
                                    setSearch(val);
                                    setPage(1);
                                },
                                onSearch: () => setPage(1),
                                placeholder:
                                    'Tra cứu mã biên nhận, tên thí chủ, quỹ...',
                            }}
                            pagination={{
                                page,
                                onPageChange: setPage,
                                totalRecords: filteredDonations.length,
                                recordsPerPage,
                                onRecordsPerPageChange: (nextSize) => {
                                    setRecordsPerPage(nextSize);
                                    setPage(1);
                                },
                                recordsPerPageOptions: [10, 20],
                            }}
                        />
                    </SectionCard>
                </AppStack>
            </ClientContainer>

            <ClientDonationModal
                opened={modalOpen}
                onClose={() => setModalOpen(false)}
                initialFundId={selectedFundId}
            />
        </>
    );
}

export default function DonationPage() {
    return (
        <ClientPortalShell initialRoute="donation">
            <DonationView />
        </ClientPortalShell>
    );
}
