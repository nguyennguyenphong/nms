import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

import ClientArticleCard from '@/features/user/components/ClientArticleCard';
import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_NEWS } from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import {
    AppSimpleGrid,
    AppStack,
    EmptyState,
    PaginationControl,
    SelectField,
} from '@/shared/ui';

type NewsSortKey = 'priority' | 'popular';

export function NewsIndexView() {
    const { navigate } = useClientNavigation();
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState<string | null>(null);
    const [sortBy, setSortBy] = useState<NewsSortKey>('priority');
    const [page, setPage] = useState(1);

    const categoryOptions = useMemo(() => {
        const unique = Array.from(
            new Set(MOCK_NEWS.map((n) => n.category_name)),
        );
        return unique.map((name) => ({ value: name, label: name }));
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        const matches = MOCK_NEWS.filter((item) => {
            const matchSearch =
                !q ||
                item.title.toLowerCase().includes(q) ||
                item.summary.toLowerCase().includes(q) ||
                item.tags.some((t) => t.toLowerCase().includes(q));
            const matchCat = !category || item.category_name === category;
            return matchSearch && matchCat;
        });

        return matches.toSorted((a, b) =>
            sortBy === 'popular'
                ? b.view_count - a.view_count
                : a.priority_level - b.priority_level,
        );
    }, [search, category, sortBy]);

    return (
        <>
            <Head title="Tin tức & Phật sự" />

            <ClientContainer>
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Thông tin Phật sự"
                        title="Tin tức & Hoạt động Tự viện"
                        description="Cập nhật kịp thời các đại lễ, khóa tu, công tác từ thiện xã hội và thông báo sinh hoạt đạo tràng."
                    />

                    <ClientFilterBar
                        search={search}
                        onSearchChange={(val) => {
                            setSearch(val);
                            setPage(1);
                        }}
                        searchPlaceholder="Tìm kiếm tin tức, thẻ chủ đề..."
                        category={category}
                        onCategoryChange={(val) => {
                            setCategory(val);
                            setPage(1);
                        }}
                        categoryOptions={categoryOptions}
                        extraSlot={
                            <div className="w-full md:w-52">
                                <SelectField
                                    aria-label="Sắp xếp bài viết"
                                    value={sortBy}
                                    onChange={(val) =>
                                        setSortBy(
                                            (val as NewsSortKey) ?? 'priority',
                                        )
                                    }
                                    data={[
                                        {
                                            value: 'priority',
                                            label: 'Mới & Tiêu điểm',
                                        },
                                        {
                                            value: 'popular',
                                            label: 'Xem nhiều nhất',
                                        },
                                    ]}
                                />
                            </div>
                        }
                        hasActiveFilters={Boolean(
                            search || category || sortBy !== 'priority',
                        )}
                        onReset={() => {
                            setSearch('');
                            setCategory(null);
                            setSortBy('priority');
                            setPage(1);
                        }}
                    />

                    {filtered.length === 0 ? (
                        <EmptyState
                            title="Không tìm thấy bài viết phù hợp"
                            description="Quý Phật tử vui lòng thử lại với từ khóa khác hoặc đặt lại bộ lọc."
                        />
                    ) : (
                        <>
                            <AppSimpleGrid
                                cols={{ base: 1, md: 2, lg: 3 }}
                                spacing="md"
                            >
                                {filtered.map((item) => (
                                    <ClientArticleCard
                                        key={item.id}
                                        item={item}
                                        onOpen={(article) =>
                                            navigate('news-detail', {
                                                slug: article.slug,
                                            })
                                        }
                                    />
                                ))}
                            </AppSimpleGrid>

                            <PaginationControl
                                value={page}
                                onChange={setPage}
                                total={1}
                                totalItems={filtered.length}
                                itemLabel="bài viết"
                            />
                        </>
                    )}
                </AppStack>
            </ClientContainer>
        </>
    );
}

export default function NewsIndexPage() {
    return (
        <ClientPortalShell initialRoute="news">
            <NewsIndexView />
        </ClientPortalShell>
    );
}
