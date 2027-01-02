import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useMemo, useState } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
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
    MOCK_DHARMA_VOICES,
    MOCK_SCRIPTURES,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import type {
    ClientDharmaVoiceItem,
    ClientScriptureItem,
} from '@/features/user/types';
import {
    AppGroup,
    AppModal,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    EmptyState,
    OptimizedImage,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function DharmaVoiceView() {
    const [tab, setTab] = useState<string>('voices');
    const [search, setSearch] = useState('');
    const [typeFilter, setTypeFilter] = useState<string | null>(null);
    const [activeVoice, setActiveVoice] =
        useState<ClientDharmaVoiceItem | null>(null);
    const [activeScripture, setActiveScripture] =
        useState<ClientScriptureItem | null>(null);

    const filteredVoices = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_DHARMA_VOICES.filter((v) => {
            const matchQ =
                !q ||
                v.title.toLowerCase().includes(q) ||
                v.monastic_name.toLowerCase().includes(q) ||
                v.category_name.toLowerCase().includes(q);
            const matchType = !typeFilter || v.type === typeFilter;
            return matchQ && matchType;
        });
    }, [search, typeFilter]);

    const filteredScriptures = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_SCRIPTURES.filter(
            (s) =>
                !q ||
                s.title.toLowerCase().includes(q) ||
                s.author.toLowerCase().includes(q) ||
                s.category_name.toLowerCase().includes(q),
        );
    }, [search]);

    return (
        <>
            <Head title="Pháp âm & Kinh tạng" />

            <ClientContainer>
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Kho tàng Tu học"
                        title="Pháp âm Khai thị & Kinh sách Phật học"
                        description="Lắng nghe các thời pháp thoại audio, video và đọc hoặc tải về miễn phí các bản kinh điển Việt dịch."
                    />

                    <ClientTabs
                        value={tab}
                        onChange={(v) => setTab(v ?? 'voices')}
                        items={[
                            {
                                value: 'voices',
                                label: 'Pháp âm & Pháp thoại',
                                icon: <Icon name="volume" size={16} />,
                                badge: (
                                    <ClientBadge tone="amber" variant="light">
                                        {MOCK_DHARMA_VOICES.length}
                                    </ClientBadge>
                                ),
                            },
                            {
                                value: 'scriptures',
                                label: 'Kinh tạng & Tài liệu PDF',
                                icon: <Icon name="book" size={16} />,
                                badge: (
                                    <ClientBadge tone="teal" variant="light">
                                        {MOCK_SCRIPTURES.length}
                                    </ClientBadge>
                                ),
                            },
                        ]}
                    >
                        <div className="mt-4">
                            <ClientFilterBar
                                search={search}
                                onSearchChange={setSearch}
                                searchPlaceholder="Tìm bài giảng, giảng sư, tên kinh..."
                                category={tab === 'voices' ? typeFilter : null}
                                onCategoryChange={
                                    tab === 'voices' ? setTypeFilter : undefined
                                }
                                categoryOptions={
                                    tab === 'voices'
                                        ? [
                                              {
                                                  value: 'audio',
                                                  label: 'Pháp âm Audio',
                                              },
                                              {
                                                  value: 'video',
                                                  label: 'Video Pháp thoại',
                                              },
                                              {
                                                  value: 'text',
                                                  label: 'Bài giảng Văn bản',
                                              },
                                          ]
                                        : undefined
                                }
                                categoryPlaceholder="Tất cả định dạng"
                                hasActiveFilters={Boolean(search || typeFilter)}
                                onReset={() => {
                                    setSearch('');
                                    setTypeFilter(null);
                                }}
                            />
                        </div>

                        <ClientTabPanel value="voices" pt="md">
                            {filteredVoices.length === 0 ? (
                                <EmptyState
                                    title="Không tìm thấy bài pháp âm phù hợp"
                                    description="Vui lòng thử lại với từ khóa khác."
                                />
                            ) : (
                                <AppSimpleGrid
                                    cols={{ base: 1, md: 2, lg: 3 }}
                                    spacing="md"
                                >
                                    {filteredVoices.map((voice) => (
                                        <AppPaper
                                            key={voice.id}
                                            radius="md"
                                            withBorder
                                            className="flex flex-col overflow-hidden border-stone-200/90 bg-white transition hover:border-amber-300 hover:shadow-md"
                                        >
                                            <div className="relative aspect-16/10 bg-stone-100">
                                                <OptimizedImage
                                                    src={voice.thumbnail}
                                                    alt={voice.title}
                                                    width={640}
                                                    height={400}
                                                    className="h-full w-full object-cover"
                                                />
                                                <div className="absolute top-3 left-3 flex gap-1.5">
                                                    <ClientBadge
                                                        tone="amber"
                                                        variant="filled"
                                                    >
                                                        {voice.type_label}
                                                    </ClientBadge>
                                                </div>
                                                <div className="absolute right-3 bottom-3 rounded-md bg-stone-900/80 px-2 py-0.5 text-xs font-medium text-white">
                                                    {voice.duration_formatted}
                                                </div>
                                            </div>
                                            <div className="flex flex-1 flex-col p-4">
                                                <AppText size="xs" c="dimmed">
                                                    {voice.category_name} ·{' '}
                                                    {voice.published_at}
                                                </AppText>
                                                <AppTitle
                                                    order={3}
                                                    className="mt-1 line-clamp-2 text-base font-bold"
                                                >
                                                    {voice.title}
                                                </AppTitle>
                                                <AppText
                                                    size="xs"
                                                    fw={600}
                                                    className="mt-1 text-amber-900"
                                                >
                                                    Giảng sư:{' '}
                                                    {voice.monastic_name}
                                                </AppText>
                                                <AppText
                                                    size="sm"
                                                    c="dimmed"
                                                    className="mt-2 line-clamp-2 flex-1"
                                                >
                                                    {voice.description}
                                                </AppText>
                                                <div className="mt-4 flex items-center justify-between border-t border-stone-100 pt-3">
                                                    <AppText
                                                        size="xs"
                                                        c="dimmed"
                                                    >
                                                        {voice.view_count.toLocaleString(
                                                            'vi-VN',
                                                        )}{' '}
                                                        lượt nghe
                                                    </AppText>
                                                    <ClientButton
                                                        size="xs"
                                                        variant="primary"
                                                        onClick={() =>
                                                            setActiveVoice(
                                                                voice,
                                                            )
                                                        }
                                                    >
                                                        {voice.type === 'text'
                                                            ? 'Đọc bài giảng'
                                                            : 'Nghe / Xem ngay'}
                                                    </ClientButton>
                                                </div>
                                            </div>
                                        </AppPaper>
                                    ))}
                                </AppSimpleGrid>
                            )}
                        </ClientTabPanel>

                        <ClientTabPanel value="scriptures" pt="md">
                            {filteredScriptures.length === 0 ? (
                                <EmptyState
                                    title="Không tìm thấy kinh sách phù hợp"
                                    description="Vui lòng thử lại với từ khóa khác."
                                />
                            ) : (
                                <AppSimpleGrid
                                    cols={{ base: 1, md: 2, lg: 3 }}
                                    spacing="md"
                                >
                                    {filteredScriptures.map((scripture) => (
                                        <AppPaper
                                            key={scripture.id}
                                            radius="md"
                                            withBorder
                                            className="flex flex-col overflow-hidden border-stone-200/90 bg-white transition hover:border-amber-300 hover:shadow-md"
                                        >
                                            <div className="flex gap-4 p-4">
                                                <OptimizedImage
                                                    src={scripture.cover_image}
                                                    alt={scripture.title}
                                                    width={192}
                                                    height={256}
                                                    className="h-32 w-24 shrink-0 rounded-md object-cover shadow-xs"
                                                />
                                                <div className="min-w-0 flex-1">
                                                    <ClientBadge
                                                        tone="teal"
                                                        variant="light"
                                                    >
                                                        {
                                                            scripture.category_name
                                                        }
                                                    </ClientBadge>
                                                    <AppTitle
                                                        order={3}
                                                        className="mt-1 line-clamp-2 text-base font-bold text-stone-900"
                                                    >
                                                        {scripture.title}
                                                    </AppTitle>
                                                    <AppText
                                                        size="xs"
                                                        c="dimmed"
                                                        mt={4}
                                                    >
                                                        {scripture.author}
                                                    </AppText>
                                                    <AppText
                                                        size="xs"
                                                        c="dimmed"
                                                    >
                                                        {
                                                            scripture.pdf_page_count
                                                        }{' '}
                                                        trang ·{' '}
                                                        {
                                                            scripture.pdf_file_size
                                                        }
                                                    </AppText>
                                                </div>
                                            </div>
                                            <div className="flex flex-1 flex-col px-4 pb-4">
                                                <AppText
                                                    size="sm"
                                                    c="dimmed"
                                                    className="line-clamp-2 flex-1"
                                                >
                                                    {scripture.summary}
                                                </AppText>
                                                <AppGroup
                                                    justify="space-between"
                                                    mt="md"
                                                    className="border-t border-stone-100 pt-3"
                                                >
                                                    <ClientButton
                                                        variant="soft"
                                                        size="xs"
                                                        onClick={() =>
                                                            setActiveScripture(
                                                                scripture,
                                                            )
                                                        }
                                                    >
                                                        Đọc trực tuyến
                                                    </ClientButton>
                                                    <ClientButton
                                                        variant="outline"
                                                        size="xs"
                                                        leftIcon={
                                                            <Icon
                                                                name="download"
                                                                size={14}
                                                            />
                                                        }
                                                        onClick={() =>
                                                            notifications.show({
                                                                title: 'Đang tải Kinh sách PDF',
                                                                message: `Đang chuẩn bị bản PDF "${scripture.title}" (${scripture.pdf_file_size}).`,
                                                                color: 'teal',
                                                            })
                                                        }
                                                    >
                                                        Tải PDF (
                                                        {scripture.download_count.toLocaleString(
                                                            'vi-VN',
                                                        )}
                                                        )
                                                    </ClientButton>
                                                </AppGroup>
                                            </div>
                                        </AppPaper>
                                    ))}
                                </AppSimpleGrid>
                            )}
                        </ClientTabPanel>
                    </ClientTabs>
                </AppStack>
            </ClientContainer>

            <AppModal
                opened={Boolean(activeVoice)}
                onClose={() => setActiveVoice(null)}
                title={activeVoice?.title ?? 'Pháp âm'}
                size="lg"
            >
                {activeVoice && (
                    <AppStack gap="md">
                        <AppGroup justify="space-between">
                            <ClientBadge tone="amber" variant="filled">
                                {activeVoice.type_label}
                            </ClientBadge>
                            <AppText size="xs" c="dimmed">
                                Giảng sư: {activeVoice.monastic_name} ·{' '}
                                {activeVoice.duration_formatted}
                            </AppText>
                        </AppGroup>

                        {activeVoice.type !== 'text' ? (
                            <div className="rounded-xl border border-amber-200 bg-stone-900 p-6 text-center text-white">
                                <AppText size="sm" fw={600}>
                                    Trình phát{' '}
                                    {activeVoice.type === 'video'
                                        ? 'Video Pháp thoại'
                                        : 'Pháp âm Audio'}
                                </AppText>
                                <AppText
                                    size="xs"
                                    className="mt-1 text-stone-400"
                                >
                                    Sẵn sàng kết nối stream media_url từ hệ
                                    thống quản trị.
                                </AppText>
                                <div className="mt-4 flex justify-center">
                                    <audio
                                        controls
                                        aria-label={`Phát ${activeVoice.title}`}
                                        className="w-full max-w-md"
                                    >
                                        <track kind="captions" />
                                    </audio>
                                </div>
                            </div>
                        ) : null}

                        <AppPaper
                            p="md"
                            radius="md"
                            withBorder
                            className="bg-amber-50/40"
                        >
                            <AppText
                                size="sm"
                                className="leading-relaxed text-stone-800"
                            >
                                {activeVoice.content}
                            </AppText>
                        </AppPaper>
                    </AppStack>
                )}
            </AppModal>

            <AppModal
                opened={Boolean(activeScripture)}
                onClose={() => setActiveScripture(null)}
                title={activeScripture?.title ?? 'Đọc Kinh sách'}
                size="lg"
            >
                {activeScripture && (
                    <AppStack gap="md">
                        <AppGroup justify="space-between">
                            <ClientBadge tone="teal" variant="filled">
                                {activeScripture.category_name}
                            </ClientBadge>
                            <AppText size="xs" c="dimmed">
                                Dịch giả: {activeScripture.translator}
                            </AppText>
                        </AppGroup>
                        <AppPaper
                            p="lg"
                            radius="md"
                            withBorder
                            className="bg-[#fffdf7]"
                        >
                            <AppText
                                size="md"
                                className="leading-loose text-stone-900"
                            >
                                {activeScripture.content}
                            </AppText>
                        </AppPaper>
                    </AppStack>
                )}
            </AppModal>
        </>
    );
}

export default function DharmaVoicePage() {
    return (
        <ClientPortalShell initialRoute="dharma-voice">
            <DharmaVoiceView />
        </ClientPortalShell>
    );
}
