import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_GALLERY } from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import {
    AppGroup,
    AppModal,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    EmptyState,
    OptimizedImage,
} from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function GalleryView() {
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState<string | null>(null);
    const [activeIndex, setActiveIndex] = useState<number | null>(null);

    const categoryOptions = useMemo(() => {
        const names = Array.from(
            new Set(MOCK_GALLERY.map((g) => g.category_name)),
        );
        return names.map((name) => ({ value: name, label: name }));
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_GALLERY.filter((item) => {
            const matchQ =
                !q ||
                item.title.toLowerCase().includes(q) ||
                item.description.toLowerCase().includes(q);
            const matchCat = !category || item.category_name === category;
            return matchQ && matchCat;
        });
    }, [search, category]);

    const activeItem =
        activeIndex !== null ? (filtered[activeIndex] ?? null) : null;

    return (
        <>
            <Head title="Thư viện Hình ảnh" />

            <ClientContainer>
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Khoảnh khắc Thanh tịnh"
                        title="Thư viện Hình ảnh Phật sự"
                        description="Lưu giữ những hình ảnh trang nghiêm về kiến trúc tự viện, các đại lễ và khóa tu tập."
                    />

                    <ClientFilterBar
                        search={search}
                        onSearchChange={setSearch}
                        searchPlaceholder="Tìm kiếm album, hình ảnh..."
                        category={category}
                        onCategoryChange={setCategory}
                        categoryOptions={categoryOptions}
                        hasActiveFilters={Boolean(search || category)}
                        onReset={() => {
                            setSearch('');
                            setCategory(null);
                        }}
                    />

                    {filtered.length === 0 ? (
                        <EmptyState
                            title="Không tìm thấy hình ảnh phù hợp"
                            description="Quý Phật tử vui lòng thử từ khóa khác."
                        />
                    ) : (
                        <AppSimpleGrid
                            cols={{ base: 1, sm: 2, lg: 4 }}
                            spacing="md"
                        >
                            {filtered.map((item, idx) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    aria-label={`Xem hình ảnh ${item.title}`}
                                    onClick={() => setActiveIndex(idx)}
                                    className="block w-full text-left"
                                >
                                    <AppPaper
                                        radius="md"
                                        withBorder
                                        className="group overflow-hidden border-stone-200/90 bg-white transition hover:border-amber-300 hover:shadow-md"
                                    >
                                        <div className="relative aspect-4/3 overflow-hidden bg-stone-100">
                                            <OptimizedImage
                                                src={item.image_url}
                                                alt={item.title}
                                                width={640}
                                                height={480}
                                                className="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                            />
                                            <div className="absolute top-2.5 left-2.5">
                                                <ClientBadge
                                                    tone="amber"
                                                    variant="filled"
                                                >
                                                    {item.category_name}
                                                </ClientBadge>
                                            </div>
                                        </div>
                                        <div className="p-3.5">
                                            <AppTitle
                                                order={3}
                                                className="line-clamp-1 text-sm font-bold text-stone-900"
                                            >
                                                {item.title}
                                            </AppTitle>
                                            <AppText
                                                size="xs"
                                                c="dimmed"
                                                mt={4}
                                            >
                                                {item.taken_at} ·{' '}
                                                {item.photographer}
                                            </AppText>
                                        </div>
                                    </AppPaper>
                                </button>
                            ))}
                        </AppSimpleGrid>
                    )}
                </AppStack>
            </ClientContainer>

            <AppModal
                opened={Boolean(activeItem)}
                onClose={() => setActiveIndex(null)}
                title={activeItem?.title ?? 'Hình ảnh'}
                size="xl"
            >
                {activeItem && activeIndex !== null && (
                    <AppStack gap="md">
                        <div className="overflow-hidden rounded-lg bg-stone-950">
                            <OptimizedImage
                                src={activeItem.image_url}
                                alt={activeItem.title}
                                width={1200}
                                height={800}
                                className="max-h-[65vh] w-full object-contain"
                            />
                        </div>
                        <AppGroup justify="space-between" wrap="wrap">
                            <div>
                                <AppText size="sm" fw={600}>
                                    {activeItem.description}
                                </AppText>
                                <AppText size="xs" c="dimmed">
                                    {activeItem.category_name} ·{' '}
                                    {activeItem.taken_at} ·{' '}
                                    {activeItem.photographer}
                                </AppText>
                            </div>
                            <AppGroup gap="xs">
                                <ClientButton
                                    variant="outline"
                                    size="xs"
                                    aria-label="Xem ảnh trước"
                                    disabled={activeIndex <= 0}
                                    onClick={() =>
                                        setActiveIndex(activeIndex - 1)
                                    }
                                >
                                    ‹ Ảnh trước
                                </ClientButton>
                                <ClientButton
                                    variant="primary"
                                    size="xs"
                                    aria-label="Xem ảnh tiếp theo"
                                    disabled={
                                        activeIndex >= filtered.length - 1
                                    }
                                    onClick={() =>
                                        setActiveIndex(activeIndex + 1)
                                    }
                                >
                                    Ảnh tiếp ›
                                </ClientButton>
                            </AppGroup>
                        </AppGroup>
                    </AppStack>
                )}
            </AppModal>
        </>
    );
}

export default function GalleryPage() {
    return (
        <ClientPortalShell initialRoute="gallery">
            <GalleryView />
        </ClientPortalShell>
    );
}
