import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useMemo, useState } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientRetreatEventCard from '@/features/user/components/ClientRetreatEventCard';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import ClientTabs, {
    ClientTabPanel,
} from '@/features/user/components/ui/ClientTabs';
import {
    MOCK_EVENTS,
    MOCK_RETREATS,
} from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { retreatQuickRegistrationSchema } from '@/features/user/schemas/registrationSchemas';
import {
    AppGrid,
    AppGroup,
    AppModal,
    AppSimpleGrid,
    AppStack,
    EmptyState,
    TextareaField,
    TextField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';

export function RitualRetreatView() {
    const [tab, setTab] = useState('retreats');
    const [search, setSearch] = useState('');
    const [registerTarget, setRegisterTarget] = useState<string | null>(null);

    const form = useClientValidatedForm({
        initialValues: {
            full_name: '',
            dharma_name: '',
            phone: '',
            note: '',
        },
        schema: retreatQuickRegistrationSchema,
    });

    const filteredRetreats = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_RETREATS.filter(
            (r) =>
                !q ||
                r.retreat_name.toLowerCase().includes(q) ||
                r.category_name.toLowerCase().includes(q),
        );
    }, [search]);

    const filteredEvents = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_EVENTS.filter(
            (e) =>
                !q ||
                e.title.toLowerCase().includes(q) ||
                e.category_name.toLowerCase().includes(q),
        );
    }, [search]);

    const handleCloseModal = () => {
        setRegisterTarget(null);
        form.reset();
    };

    const handleRegister = form.handleSubmit((data) => {
        notifications.show({
            title: 'Đăng ký Tham dự Thành công',
            message: `Ban Tổ chức đã ghi nhận đăng ký của ${data.full_name} cho "${registerTarget}".`,
            color: 'teal',
        });
        handleCloseModal();
    });

    return (
        <>
            <Head title="Nghi lễ & Khóa tu" />

            <ClientContainer>
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Thời khóa & Sinh hoạt Đạo tràng"
                        title="Nghi lễ Truyền thống & Khóa tu Tập trung"
                        description="Theo dõi lịch khóa tu Một Ngày An Lạc, khóa thiền nội trú và các ngày đại lễ tại Tự viện."
                    />

                    <ClientTabs
                        value={tab}
                        onChange={(v) => setTab(v ?? 'retreats')}
                        items={[
                            {
                                value: 'retreats',
                                label: 'Khóa tu Tập trung',
                                icon: <Icon name="flower" size={16} />,
                                badge: (
                                    <ClientBadge tone="amber" variant="light">
                                        {MOCK_RETREATS.length}
                                    </ClientBadge>
                                ),
                            },
                            {
                                value: 'events',
                                label: 'Đại lễ & Sự kiện Tự viện',
                                icon: <Icon name="calendarEvent" size={16} />,
                                badge: (
                                    <ClientBadge tone="teal" variant="light">
                                        {MOCK_EVENTS.length}
                                    </ClientBadge>
                                ),
                            },
                        ]}
                    >
                        <div className="mt-4">
                            <ClientFilterBar
                                search={search}
                                onSearchChange={setSearch}
                                searchPlaceholder="Tìm khóa tu, đại lễ..."
                                hasActiveFilters={Boolean(search)}
                                onReset={() => setSearch('')}
                            />
                        </div>

                        <ClientTabPanel value="retreats" pt="md">
                            {filteredRetreats.length === 0 ? (
                                <EmptyState
                                    title="Chưa có khóa tu phù hợp"
                                    description="Quý Phật tử vui lòng thử từ khóa khác."
                                />
                            ) : (
                                <AppSimpleGrid
                                    cols={{ base: 1, md: 2, lg: 3 }}
                                    spacing="md"
                                >
                                    {filteredRetreats.map((r) => (
                                        <ClientRetreatEventCard
                                            key={r.id}
                                            title={r.retreat_name}
                                            categoryName={r.category_name}
                                            description={r.description}
                                            timeRange={`${r.start_time_formatted} – ${r.end_time_formatted}`}
                                            location={r.location}
                                            thumbnail={r.thumbnail}
                                            currentParticipants={
                                                r.current_participants
                                            }
                                            maxParticipants={r.max_participants}
                                            feeAmount={r.fee_amount}
                                            statusLabel={r.status_label}
                                            onAction={() =>
                                                setRegisterTarget(
                                                    r.retreat_name,
                                                )
                                            }
                                        />
                                    ))}
                                </AppSimpleGrid>
                            )}
                        </ClientTabPanel>

                        <ClientTabPanel value="events" pt="md">
                            {filteredEvents.length === 0 ? (
                                <EmptyState
                                    title="Chưa có sự kiện phù hợp"
                                    description="Quý Phật tử vui lòng thử từ khóa khác."
                                />
                            ) : (
                                <AppSimpleGrid
                                    cols={{ base: 1, md: 2, lg: 3 }}
                                    spacing="md"
                                >
                                    {filteredEvents.map((ev) => (
                                        <ClientRetreatEventCard
                                            key={ev.id}
                                            title={ev.title}
                                            categoryName={ev.category_name}
                                            description={ev.description}
                                            timeRange={`${ev.start_date_formatted} – ${ev.end_date_formatted}`}
                                            location={ev.location}
                                            thumbnail={ev.thumbnail}
                                            currentParticipants={
                                                ev.current_participants
                                            }
                                            maxParticipants={
                                                ev.max_participants
                                            }
                                            statusLabel={ev.status_label}
                                            statusColor="amber"
                                            actionLabel={
                                                ev.requires_registration
                                                    ? 'Đăng ký tham dự'
                                                    : 'Xem thông tin'
                                            }
                                            onAction={() =>
                                                setRegisterTarget(ev.title)
                                            }
                                        />
                                    ))}
                                </AppSimpleGrid>
                            )}
                        </ClientTabPanel>
                    </ClientTabs>
                </AppStack>
            </ClientContainer>

            <AppModal
                opened={Boolean(registerTarget)}
                onClose={handleCloseModal}
                title="Đăng ký Tham dự Khóa tu / Đại lễ"
                size="md"
            >
                <form onSubmit={handleRegister} noValidate>
                    <AppStack gap="md">
                        <AppText size="sm" fw={600} className="text-amber-900">
                            Chương trình: {registerTarget}
                        </AppText>
                        <AppGrid>
                            <AppGrid.Col span={{ base: 12, sm: 6 }}>
                                <TextField
                                    label="Họ và tên"
                                    placeholder="Nguyễn Văn A"
                                    required
                                    value={form.values.full_name}
                                    error={form.errors.full_name}
                                    aria-invalid={Boolean(
                                        form.errors.full_name,
                                    )}
                                    onChange={(e) =>
                                        form.setField(
                                            'full_name',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                            <AppGrid.Col span={{ base: 12, sm: 6 }}>
                                <TextField
                                    label="Pháp danh (nếu có)"
                                    placeholder="Diệu Tâm"
                                    value={form.values.dharma_name}
                                    error={form.errors.dharma_name}
                                    aria-invalid={Boolean(
                                        form.errors.dharma_name,
                                    )}
                                    onChange={(e) =>
                                        form.setField(
                                            'dharma_name',
                                            e.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                        </AppGrid>
                        <TextField
                            label="Số điện thoại liên hệ"
                            placeholder="0905 xxx xxx"
                            required
                            value={form.values.phone}
                            error={form.errors.phone}
                            aria-invalid={Boolean(form.errors.phone)}
                            onChange={(e) =>
                                form.setField('phone', e.currentTarget.value)
                            }
                        />
                        <TextareaField
                            label="Lưu ý ăn chay / Sức khỏe (nếu có)"
                            placeholder="Ví dụ: Cần mượn áo tràng cỡ L..."
                            minRows={2}
                            value={form.values.note}
                            error={form.errors.note}
                            aria-invalid={Boolean(form.errors.note)}
                            onChange={(e) =>
                                form.setField('note', e.currentTarget.value)
                            }
                        />
                        <AppGroup justify="flex-end">
                            <ClientButton
                                variant="outline"
                                onClick={handleCloseModal}
                                disabled={form.isSubmitting}
                            >
                                Hủy
                            </ClientButton>
                            <ClientButton
                                type="submit"
                                variant="primary"
                                loading={form.isSubmitting}
                            >
                                Xác nhận Đăng ký
                            </ClientButton>
                        </AppGroup>
                    </AppStack>
                </form>
            </AppModal>
        </>
    );
}

export default function RitualRetreatPage() {
    return (
        <ClientPortalShell initialRoute="ritual-retreat">
            <RitualRetreatView />
        </ClientPortalShell>
    );
}
