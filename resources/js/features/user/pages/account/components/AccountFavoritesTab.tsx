import { notifications } from '@mantine/notifications';
import { useState } from 'react';

import {
    ClientBadge,
    ClientButton,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_NEWS } from '@/features/user/data/mockPortalData';
import { EmptyState, OptimizedImage, SectionCard } from '@/shared/ui';

export default function AccountFavoritesTab() {
    const { navigate } = useClientNavigation();
    const [savedIds, setSavedIds] = useState<number[]>(
        MOCK_NEWS.slice(0, 3).map((n) => n.id),
    );

    const savedItems = MOCK_NEWS.filter((n) => savedIds.includes(n.id));

    return (
        <SectionCard
            title="Bài viết & Pháp âm Đã lưu yêu thích"
            description="Danh sách các bài viết Phật sự, kinh sách quý vị đã đánh dấu để đọc lại."
        >
            {savedItems.length === 0 ? (
                <EmptyState
                    title="Chưa có bài viết yêu thích"
                    description="Quý Phật tử có thể lưu bài viết tại trang Tin tức & Phật sự."
                />
            ) : (
                <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {savedItems.map((item) => (
                        <ClientCard
                            key={item.id}
                            padding="none"
                            className="flex flex-col overflow-hidden"
                        >
                            <div className="aspect-16/10 bg-stone-100">
                                <OptimizedImage
                                    src={item.thumbnail}
                                    alt={item.title}
                                    width={480}
                                    height={300}
                                    className="h-full w-full object-cover"
                                />
                            </div>
                            <div className="flex flex-1 flex-col p-4">
                                <ClientBadge tone="amber" variant="light">
                                    {item.category_name}
                                </ClientBadge>
                                <h3 className="mt-2 line-clamp-2 text-sm font-bold text-stone-900">
                                    {item.title}
                                </h3>
                                <p className="mt-1 line-clamp-2 flex-1 text-xs text-stone-600">
                                    {item.summary}
                                </p>
                                <div className="mt-4 flex items-center justify-between gap-2 border-t border-stone-100 pt-3">
                                    <ClientButton
                                        size="xs"
                                        variant="soft"
                                        onClick={() =>
                                            navigate('news-detail', {
                                                slug: item.slug,
                                            })
                                        }
                                    >
                                        Đọc bài
                                    </ClientButton>
                                    <button
                                        type="button"
                                        aria-label={`Bỏ lưu bài viết ${item.title}`}
                                        onClick={() => {
                                            setSavedIds((prev) =>
                                                prev.filter(
                                                    (id) => id !== item.id,
                                                ),
                                            );
                                            notifications.show({
                                                title: 'Đã bỏ lưu',
                                                message:
                                                    'Đã xóa khỏi mục yêu thích.',
                                                color: 'gray',
                                            });
                                        }}
                                        className="text-xs font-medium text-stone-500 hover:text-red-600"
                                    >
                                        Bỏ lưu
                                    </button>
                                </div>
                            </div>
                        </ClientCard>
                    ))}
                </div>
            )}
        </SectionCard>
    );
}
