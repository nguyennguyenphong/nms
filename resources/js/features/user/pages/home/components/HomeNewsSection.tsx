import ClientArticleCard from '@/features/user/components/ClientArticleCard';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import { MOCK_NEWS } from '@/features/user/data/mockPortalData';
import type {
    ClientNavigationParams,
    ClientRouteKey,
} from '@/features/user/types';

export default function HomeNewsSection({
    onNavigate,
}: {
    onNavigate: (
        route: ClientRouteKey,
        params?: ClientNavigationParams,
    ) => void;
}) {
    return (
        <section aria-label="Tin tức Tự viện mới nhất">
            <ClientSectionHeader
                eyebrow="Phật sự & Hoạt động"
                title="Tin tức Tự viện Mới nhất"
                description="Cập nhật thông tin đại lễ, khóa tu và các hoạt động thiện nguyện tại Thiền viện."
                actionLabel="Xem tất cả tin tức"
                onAction={() => onNavigate('news')}
            />
            <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                {MOCK_NEWS.slice(0, 3).map((item) => (
                    <ClientArticleCard
                        key={item.id}
                        item={item}
                        onOpen={(article) =>
                            onNavigate('news-detail', { slug: article.slug })
                        }
                    />
                ))}
            </div>
        </section>
    );
}
