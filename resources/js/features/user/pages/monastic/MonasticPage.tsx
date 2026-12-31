import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
    ClientDivider,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_MONASTICS } from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import type { ClientMonasticItem } from '@/features/user/types';
import {
    AppGroup,
    AppModal,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    EmptyState,
} from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export interface MonasticPageProps {
    monastics?: ClientMonasticItem[];
}

export function MonasticView({ monastics }: MonasticPageProps = {}) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState<string | null>(null);
    const [selected, setSelected] = useState<ClientMonasticItem | null>(null);

    const sourceList = useMemo(
        () =>
            monastics &&
            monastics.length > 0 &&
            typeof monastics[0]?.dharma_name === 'string'
                ? monastics
                : MOCK_MONASTICS,
        [monastics],
    );

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return sourceList.filter((m) => {
            const matchQ =
                !q ||
                m.dharma_name.toLowerCase().includes(q) ||
                m.role_at_temple.toLowerCase().includes(q) ||
                m.rank_title.toLowerCase().includes(q);
            const matchStatus =
                !statusFilter ||
                (statusFilter === 'current' && m.is_current) ||
                (statusFilter === 'deceased' && m.is_deceased);
            return matchQ && matchStatus;
        });
    }, [search, sourceList, statusFilter]);

    return (
        <>
            <Head title="Chư Tăng Ni Tự viện" />

            <ClientContainer>
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Tăng Bảo Hiện Tiền"
                        title="Danh sách Chư Tôn Đức Tăng Ni"
                        description="Thông tin pháp danh, chức vụ, truyền thừa và hành trạng tu học của chư Tôn đức đang trụ xứ và các bậc Tổ sư khai sơn."
                    />

                    <ClientFilterBar
                        search={search}
                        onSearchChange={setSearch}
                        searchPlaceholder="Tìm theo Pháp danh, giáo phẩm, chức vụ..."
                        category={statusFilter}
                        onCategoryChange={setStatusFilter}
                        categoryOptions={[
                            {
                                value: 'current',
                                label: 'Đang trụ xứ hành đạo',
                            },
                            {
                                value: 'deceased',
                                label: 'Chư Tổ sư đã viên tịch',
                            },
                        ]}
                        categoryPlaceholder="Tất cả Chư Tăng Ni"
                        hasActiveFilters={Boolean(search || statusFilter)}
                        onReset={() => {
                            setSearch('');
                            setStatusFilter(null);
                        }}
                    />

                    {filtered.length === 0 ? (
                        <EmptyState
                            title="Không tìm thấy vị Tăng Ni nào phù hợp"
                            description="Vui lòng thử lại với từ khóa khác."
                        />
                    ) : (
                        <AppSimpleGrid
                            cols={{ base: 1, sm: 2, lg: 4 }}
                            spacing="md"
                        >
                            {filtered.map((item) => (
                                <AppPaper
                                    key={item.id}
                                    p="lg"
                                    radius="md"
                                    withBorder
                                    className="flex flex-col border-stone-200/90 bg-white transition hover:border-amber-300 hover:shadow-md"
                                >
                                    <div className="flex flex-col items-center text-center">
                                        <ClientAvatar
                                            src={item.avatar}
                                            size={88}
                                            label={item.dharma_name}
                                            className="ring-2 ring-amber-200"
                                        />
                                        <AppGroup gap={6} mt="md">
                                            <ClientBadge
                                                tone="amber"
                                                variant="light"
                                            >
                                                {item.rank_title}
                                            </ClientBadge>
                                            {item.is_deceased && (
                                                <ClientBadge
                                                    tone="stone"
                                                    variant="light"
                                                >
                                                    Tổ sư Khai sơn
                                                </ClientBadge>
                                            )}
                                        </AppGroup>
                                        <AppTitle
                                            order={3}
                                            className="mt-2 text-base font-bold text-stone-900"
                                        >
                                            {item.dharma_name}
                                        </AppTitle>
                                        <AppText size="xs" c="dimmed">
                                            {item.han_nom_name} ·{' '}
                                            {item.lineage_sect}
                                        </AppText>
                                        <AppText
                                            size="sm"
                                            fw={600}
                                            className="mt-2 text-amber-900"
                                        >
                                            {item.role_at_temple}
                                        </AppText>
                                    </div>

                                    <ClientDivider className="my-4" />

                                    <AppText
                                        size="xs"
                                        c="dimmed"
                                        className="line-clamp-3 flex-1 text-center"
                                    >
                                        {item.biography}
                                    </AppText>

                                    <ClientButton
                                        variant="soft"
                                        size="xs"
                                        fullWidth
                                        className="mt-4"
                                        onClick={() => setSelected(item)}
                                    >
                                        Xem Tiểu sử & Hành trạng
                                    </ClientButton>
                                </AppPaper>
                            ))}
                        </AppSimpleGrid>
                    )}
                </AppStack>
            </ClientContainer>

            <AppModal
                opened={Boolean(selected)}
                onClose={() => setSelected(null)}
                title={
                    selected
                        ? `${selected.rank_title} ${selected.dharma_name}`
                        : ''
                }
                size="md"
            >
                {selected && (
                    <AppStack gap="md">
                        <div className="flex items-center gap-4">
                            <ClientAvatar
                                src={selected.avatar}
                                size={72}
                                label={selected.dharma_name}
                            />
                            <div>
                                <AppTitle order={4}>
                                    {selected.dharma_name} (
                                    {selected.han_nom_name})
                                </AppTitle>
                                <AppText size="xs" c="dimmed">
                                    Thế danh: {selected.full_name} ·{' '}
                                    {selected.gender_label}
                                </AppText>
                                <AppText
                                    size="xs"
                                    fw={600}
                                    className="text-amber-900"
                                >
                                    {selected.role_at_temple}
                                </AppText>
                            </div>
                        </div>

                        <div className="grid grid-cols-2 gap-3 rounded-lg bg-stone-50 p-3 text-xs">
                            <div>
                                <span className="text-stone-500">
                                    Tông phái:
                                </span>
                                <div className="font-semibold">
                                    {selected.lineage_sect}
                                </div>
                            </div>
                            <div>
                                <span className="text-stone-500">Bổn sư:</span>
                                <div className="font-semibold">
                                    {selected.teacher_name}
                                </div>
                            </div>
                            <div>
                                <span className="text-stone-500">
                                    Năm xuất gia:
                                </span>
                                <div className="font-semibold">
                                    {selected.ordination_date}
                                </div>
                            </div>
                            <div>
                                <span className="text-stone-500">
                                    Thọ Cụ túc giới:
                                </span>
                                <div className="font-semibold">
                                    {selected.precept_date}
                                </div>
                            </div>
                            <div className="col-span-2">
                                <span className="text-stone-500">
                                    Trình độ Phật học:
                                </span>
                                <div className="font-semibold">
                                    {selected.education_level}
                                </div>
                            </div>
                        </div>

                        <AppText
                            size="sm"
                            className="leading-relaxed text-stone-700"
                        >
                            {selected.biography}
                        </AppText>
                    </AppStack>
                )}
            </AppModal>
        </>
    );
}

export default function MonasticPage(props: MonasticPageProps) {
    return (
        <ClientPortalShell initialRoute="monastic">
            <MonasticView {...props} />
        </ClientPortalShell>
    );
}
