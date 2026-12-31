import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientBadge } from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import {
    MOCK_DHARMA_VOICES,
    MOCK_EVENTS,
    MOCK_FAQS,
    MOCK_MONASTICS,
    MOCK_NEWS,
    MOCK_RETREATS,
    MOCK_SCRIPTURES,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import type { ClientRouteKey } from '@/features/user/types';
import { AppPaper, AppStack, EmptyState, SearchField } from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

interface SearchEntry {
    id: string;
    type: string;
    title: string;
    subtitle: string;
    route: ClientRouteKey;
    slug?: string;
}

export interface SearchPageProps {
    query?: string;
}

export function SearchView({ query: initialQuery }: SearchPageProps = {}) {
    const { params, navigate } = useClientNavigation();
    const externalSeed = params.q ?? initialQuery ?? '';
    const [queryState, setQueryState] = useState<{
        seed: string;
        value: string;
    }>({
        seed: externalSeed,
        value: externalSeed,
    });

    const query =
        queryState.seed === externalSeed ? queryState.value : externalSeed;

    const handleSearchChange = (nextValue: string) => {
        setQueryState({
            seed: externalSeed,
            value: nextValue,
        });
    };

    const allEntries = useMemo<SearchEntry[]>(
        () => [
            ...MOCK_NEWS.map((n) => ({
                id: `news-${n.id}`,
                type: 'Tin tức & Phật sự',
                title: n.title,
                subtitle: n.summary,
                route: 'news-detail' as ClientRouteKey,
                slug: n.slug,
            })),
            ...MOCK_DHARMA_VOICES.map((d) => ({
                id: `voice-${d.id}`,
                type: 'Pháp âm',
                title: d.title,
                subtitle: `${d.monastic_name} · ${d.description}`,
                route: 'dharma-voice' as ClientRouteKey,
            })),
            ...MOCK_SCRIPTURES.map((s) => ({
                id: `scripture-${s.id}`,
                type: 'Kinh sách',
                title: s.title,
                subtitle: `${s.author} · ${s.summary}`,
                route: 'dharma-voice' as ClientRouteKey,
            })),
            ...MOCK_RETREATS.map((r) => ({
                id: `retreat-${r.id}`,
                type: 'Khóa tu',
                title: r.retreat_name,
                subtitle: `${r.start_time_formatted} · ${r.location}`,
                route: 'ritual-retreat' as ClientRouteKey,
            })),
            ...MOCK_EVENTS.map((e) => ({
                id: `event-${e.id}`,
                type: 'Đại lễ & Sự kiện',
                title: e.title,
                subtitle: `${e.start_date_formatted} · ${e.location}`,
                route: 'ritual-retreat' as ClientRouteKey,
            })),
            ...MOCK_MONASTICS.map((m) => ({
                id: `monastic-${m.id}`,
                type: 'Chư Tăng Ni',
                title: `${m.rank_title} ${m.dharma_name}`,
                subtitle: `${m.role_at_temple} · ${m.lineage_sect}`,
                route: 'monastic' as ClientRouteKey,
            })),
            ...MOCK_FAQS.map((f) => ({
                id: `faq-${f.id}`,
                type: 'Hỏi đáp',
                title: f.question,
                subtitle: f.answer,
                route: 'faq' as ClientRouteKey,
            })),
        ],
        [],
    );

    const results = useMemo(() => {
        const q = query.trim().toLowerCase();
        if (!q) return allEntries.slice(0, 8);
        return allEntries.filter(
            (e) =>
                e.title.toLowerCase().includes(q) ||
                e.subtitle.toLowerCase().includes(q) ||
                e.type.toLowerCase().includes(q),
        );
    }, [allEntries, query]);

    return (
        <>
            <Head title="Tìm kiếm Toàn trang" />

            <ClientContainer size="lg">
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Tra cứu Thông tin"
                        title="Tìm kiếm Toàn Cổng Thông tin Phật tử"
                        description="Tìm nhanh tin tức, pháp âm, kinh sách, lịch khóa tu, chư Tăng Ni và giải đáp thắc mắc."
                    />

                    <div role="search" aria-label="Tìm kiếm toàn trang">
                        <SearchField
                            key={
                                query === ''
                                    ? 'empty'
                                    : `active-${externalSeed}`
                            }
                            initialValue={query}
                            onSearch={handleSearchChange}
                            placeholder="Nhập từ khóa tìm kiếm (ví dụ: Quy y, Dược Sư, Thiền, A Lưới)..."
                        />
                    </div>

                    {results.length === 0 ? (
                        <EmptyState
                            title="Không tìm thấy kết quả phù hợp"
                            description="Quý Phật tử vui lòng thử lại với từ khóa ngắn gọn hơn."
                        />
                    ) : (
                        <AppStack gap="sm">
                            {results.map((entry) => (
                                <button
                                    key={entry.id}
                                    type="button"
                                    onClick={() =>
                                        navigate(entry.route, {
                                            slug: entry.slug,
                                        })
                                    }
                                    className="block w-full text-left"
                                >
                                    <AppPaper
                                        p="md"
                                        radius="md"
                                        withBorder
                                        className="border-stone-200/90 bg-white transition hover:border-amber-300"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-2">
                                            <ClientBadge
                                                tone="amber"
                                                variant="light"
                                            >
                                                {entry.type}
                                            </ClientBadge>
                                            <AppText
                                                size="xs"
                                                fw={600}
                                                className="text-[#7c2d12]"
                                            >
                                                Xem chi tiết →
                                            </AppText>
                                        </div>
                                        <AppTitle
                                            order={3}
                                            className="mt-1.5 text-base font-bold text-stone-900"
                                        >
                                            {entry.title}
                                        </AppTitle>
                                        <AppText
                                            size="sm"
                                            c="dimmed"
                                            className="mt-1 line-clamp-2"
                                        >
                                            {entry.subtitle}
                                        </AppText>
                                    </AppPaper>
                                </button>
                            ))}
                        </AppStack>
                    )}
                </AppStack>
            </ClientContainer>
        </>
    );
}

export default function SearchPage(props: SearchPageProps) {
    return (
        <ClientPortalShell
            initialRoute="search"
            initialParams={props.query ? { q: props.query } : undefined}
        >
            <SearchView {...props} />
        </ClientPortalShell>
    );
}
