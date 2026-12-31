import { Head } from '@inertiajs/react';

import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientAccordion from '@/features/user/components/ui/ClientAccordion';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import {
    MOCK_ABBOT,
    MOCK_ACHIEVEMENTS,
    MOCK_TEMPLE_INFO,
    MOCK_TEMPLE_RULES,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import {
    AppGrid,
    AppGroup,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function IntroductionView() {
    const { navigate } = useClientNavigation();

    return (
        <>
            <Head title={`Giới thiệu Tự viện · ${MOCK_TEMPLE_INFO.name}`} />

            <ClientContainer>
                <AppStack gap="xl">
                    <AppPaper
                        p="xl"
                        radius="lg"
                        withBorder
                        className="border-amber-200 bg-gradient-to-br from-amber-50/90 via-white to-stone-50"
                    >
                        <AppStack gap="sm">
                            <AppGroup justify="space-between" wrap="wrap">
                                <ClientBadge tone="amber" variant="light">
                                    Khai sơn năm{' '}
                                    {MOCK_TEMPLE_INFO.founding_year}
                                </ClientBadge>
                                <ClientBadge tone="teal" variant="light">
                                    {MOCK_TEMPLE_INFO.sect}
                                </ClientBadge>
                            </AppGroup>
                            <AppTitle
                                order={1}
                                className="text-2xl font-bold text-stone-900 sm:text-3xl"
                            >
                                {MOCK_TEMPLE_INFO.name}
                            </AppTitle>
                            <AppText
                                size="md"
                                className="max-w-3xl text-stone-700"
                            >
                                {MOCK_TEMPLE_INFO.description}
                            </AppText>
                            <AppText
                                size="sm"
                                fw={600}
                                className="italic text-amber-900"
                            >
                                “{MOCK_TEMPLE_INFO.slogan}”
                            </AppText>
                        </AppStack>
                    </AppPaper>

                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, lg: 7 }}>
                            <SectionCard
                                title="Lịch sử Hình thành & Định hướng Hoằng pháp"
                                description={
                                    MOCK_TEMPLE_INFO.future_direction_title
                                }
                            >
                                <AppStack gap="md">
                                    <AppText
                                        size="sm"
                                        className="leading-relaxed text-stone-700"
                                    >
                                        {MOCK_TEMPLE_INFO.history}
                                    </AppText>
                                    <AppPaper
                                        p="md"
                                        radius="md"
                                        withBorder
                                        className="border-amber-200/80 bg-amber-50/40"
                                    >
                                        <AppText
                                            size="xs"
                                            fw={700}
                                            className="text-amber-900 uppercase"
                                        >
                                            Tôn chỉ & Phương châm
                                        </AppText>
                                        <AppText
                                            size="sm"
                                            mt={4}
                                            className="text-stone-800"
                                        >
                                            {
                                                MOCK_TEMPLE_INFO.orientation_content
                                            }
                                        </AppText>
                                    </AppPaper>
                                    <AppGroup gap="sm">
                                        <ClientButton
                                            variant="primary"
                                            onClick={() => navigate('monastic')}
                                        >
                                            Xem Danh sách Chư Tăng Ni
                                        </ClientButton>
                                        <ClientButton
                                            variant="soft"
                                            onClick={() =>
                                                navigate('ritual-retreat')
                                            }
                                        >
                                            Xem Lịch Khóa tu
                                        </ClientButton>
                                    </AppGroup>
                                </AppStack>
                            </SectionCard>
                        </AppGrid.Col>

                        <AppGrid.Col span={{ base: 12, lg: 5 }}>
                            <SectionCard title="Thượng tọa Viện chủ Trụ trì">
                                <AppStack gap="md">
                                    <div className="flex items-center gap-4">
                                        <ClientAvatar
                                            src={MOCK_ABBOT.avatar}
                                            size={72}
                                            label={MOCK_ABBOT.dharma_name}
                                        />
                                        <div>
                                            <ClientBadge
                                                tone="amber"
                                                variant="light"
                                            >
                                                {MOCK_ABBOT.rank_title}
                                            </ClientBadge>
                                            <AppTitle
                                                order={3}
                                                className="mt-1 text-base font-bold"
                                            >
                                                {MOCK_ABBOT.dharma_name} (
                                                {MOCK_ABBOT.han_nom_name})
                                            </AppTitle>
                                            <AppText size="xs" c="dimmed">
                                                Nhiệm kỳ trụ trì:{' '}
                                                {MOCK_ABBOT.tenure}
                                            </AppText>
                                        </div>
                                    </div>
                                    <AppText
                                        size="sm"
                                        className="leading-relaxed text-stone-700"
                                    >
                                        {MOCK_ABBOT.biography}
                                    </AppText>
                                    <blockquote className="rounded-lg border-l-4 border-amber-500 bg-stone-50 p-3 text-sm italic text-stone-700">
                                        “{MOCK_ABBOT.message}”
                                    </blockquote>
                                </AppStack>
                            </SectionCard>
                        </AppGrid.Col>
                    </AppGrid>

                    <section aria-label="Thanh quy Tự viện">
                        <ClientSectionHeader
                            eyebrow="Thanh quy Tự viện"
                            title="Nội quy & Oai nghi Khi đến Chùa"
                            description="Quý Phật tử vui lòng lưu tâm giữ gìn thanh quy để đạo tràng luôn trang nghiêm, thanh tịnh."
                        />
                        <ClientAccordion
                            items={MOCK_TEMPLE_RULES.map((rule) => ({
                                value: String(rule.id),
                                title: `${rule.code} · ${rule.title}`,
                                subtitle: `Phân nhóm: ${rule.category}`,
                                badge: (
                                    <ClientBadge
                                        tone={
                                            rule.is_mandatory
                                                ? 'amber'
                                                : 'stone'
                                        }
                                        variant="light"
                                    >
                                        {rule.is_mandatory
                                            ? 'Bắt buộc'
                                            : 'Khuyến nghị'}
                                    </ClientBadge>
                                ),
                                content: rule.content,
                            }))}
                        />
                    </section>

                    <section aria-label="Thành tựu Phật sự">
                        <ClientSectionHeader
                            eyebrow="Ghi nhận Phật sự"
                            title="Thành tựu & Bằng Tuyên dương Công đức"
                        />
                        <AppSimpleGrid cols={{ base: 1, md: 3 }} spacing="md">
                            {MOCK_ACHIEVEMENTS.map((ach) => (
                                <AppPaper
                                    key={ach.id}
                                    p="lg"
                                    radius="md"
                                    withBorder
                                    className="border-stone-200/90 bg-white"
                                >
                                    <AppGroup justify="space-between" mb="xs">
                                        <ClientBadge
                                            tone="amber"
                                            variant="filled"
                                        >
                                            Năm {ach.year}
                                        </ClientBadge>
                                        <Icon name="award" size={18} />
                                    </AppGroup>
                                    <AppTitle
                                        order={3}
                                        className="text-base font-bold text-stone-900"
                                    >
                                        {ach.title}
                                    </AppTitle>
                                    <AppText
                                        size="xs"
                                        fw={600}
                                        c="dimmed"
                                        mt={4}
                                    >
                                        {ach.issuer}
                                    </AppText>
                                    <AppText size="sm" c="dimmed" mt="xs">
                                        {ach.description}
                                    </AppText>
                                </AppPaper>
                            ))}
                        </AppSimpleGrid>
                    </section>

                    <SectionCard title="Thông tin Liên hệ & Chỉ đường">
                        <AppSimpleGrid cols={{ base: 1, sm: 3 }} spacing="md">
                            <div>
                                <AppText size="xs" c="dimmed">
                                    Địa chỉ Tự viện
                                </AppText>
                                <AppText size="sm" fw={600} mt={2}>
                                    {MOCK_TEMPLE_INFO.address}
                                </AppText>
                            </div>
                            <div>
                                <AppText size="xs" c="dimmed">
                                    Văn phòng Tri sự
                                </AppText>
                                <AppText size="sm" fw={600} mt={2}>
                                    {MOCK_TEMPLE_INFO.contact_person}
                                </AppText>
                                <AppText size="xs" c="dimmed">
                                    {MOCK_TEMPLE_INFO.phone} ·{' '}
                                    {MOCK_TEMPLE_INFO.email}
                                </AppText>
                            </div>
                            <div>
                                <AppText size="xs" c="dimmed">
                                    Giờ mở cửa lễ Phật
                                </AppText>
                                <AppText size="sm" fw={600} mt={2}>
                                    {MOCK_TEMPLE_INFO.open_hours} –{' '}
                                    {MOCK_TEMPLE_INFO.close_hours} hằng ngày
                                </AppText>
                            </div>
                        </AppSimpleGrid>
                    </SectionCard>
                </AppStack>
            </ClientContainer>
        </>
    );
}

export default function IntroductionPage() {
    return (
        <ClientPortalShell initialRoute="introduction">
            <IntroductionView />
        </ClientPortalShell>
    );
}
