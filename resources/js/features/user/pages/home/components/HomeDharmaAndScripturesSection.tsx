import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import {
    ClientBadge,
    ClientButton,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_BUDDHISM_POSTS,
    MOCK_CHARITY_ACTIVITIES,
    MOCK_DHARMA_VOICES,
    MOCK_SCRIPTURES,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { OptimizedImage } from '@/shared/ui';

export default function HomeDharmaAndScripturesSection({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    return (
        <div className="space-y-8">
            <section
                aria-label="Pháp âm khai thị và Kinh tạng Việt dịch"
                className="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                <div className="lg:col-span-7">
                    <ClientSectionHeader
                        eyebrow="Pháp âm Khai thị"
                        title="Bài giảng & Pháp thoại Chọn lọc"
                        actionLabel="Kho Pháp âm"
                        onAction={() => onNavigate('dharma-voice')}
                    />
                    <div className="space-y-3">
                        {MOCK_DHARMA_VOICES.map((voice) => (
                            <button
                                key={voice.id}
                                type="button"
                                onClick={() => onNavigate('dharma-voice')}
                                className="block w-full text-left"
                            >
                                <ClientCard className="transition hover:border-[#7c2d12]/40 hover:shadow-sm">
                                    <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                                        <OptimizedImage
                                            src={voice.thumbnail}
                                            alt={voice.title}
                                            width={256}
                                            height={192}
                                            className="h-24 w-full shrink-0 rounded-xl object-cover sm:w-32"
                                        />
                                        <div className="min-w-0 flex-1">
                                            <div className="mb-1 flex items-center gap-2">
                                                <ClientBadge
                                                    tone="amber"
                                                    variant="light"
                                                >
                                                    {voice.type_label}
                                                </ClientBadge>
                                                <span className="text-xs text-stone-500">
                                                    {voice.duration_formatted}
                                                </span>
                                            </div>
                                            <h3 className="line-clamp-1 text-base font-bold text-stone-900">
                                                {voice.title}
                                            </h3>
                                            <p className="mt-1 text-xs text-stone-500">
                                                Giảng sư: {voice.monastic_name}{' '}
                                                ·{' '}
                                                {voice.view_count.toLocaleString(
                                                    'vi-VN',
                                                )}{' '}
                                                lượt nghe
                                            </p>
                                        </div>
                                    </div>
                                </ClientCard>
                            </button>
                        ))}
                    </div>
                </div>

                <div className="lg:col-span-5">
                    <ClientSectionHeader
                        eyebrow="Kinh Tạng Việt Dịch"
                        title="Kinh Sách & Nghi Thức Hành Trì"
                        actionLabel="Thư viện Kinh"
                        onAction={() => onNavigate('dharma-voice')}
                    />
                    <div className="space-y-3">
                        {MOCK_SCRIPTURES.map((sc) => (
                            <button
                                key={sc.id}
                                type="button"
                                onClick={() => onNavigate('dharma-voice')}
                                className="block w-full text-left"
                            >
                                <ClientCard className="transition hover:border-[#7c2d12]/40 hover:shadow-sm">
                                    <div className="flex items-start gap-3">
                                        <OptimizedImage
                                            src={sc.cover_image}
                                            alt={sc.title}
                                            width={96}
                                            height={128}
                                            className="h-20 w-15 shrink-0 rounded-lg object-cover shadow-2xs"
                                        />
                                        <div className="min-w-0 flex-1">
                                            <ClientBadge
                                                tone="teal"
                                                variant="light"
                                            >
                                                {sc.category_name}
                                            </ClientBadge>
                                            <h3 className="mt-1 line-clamp-1 text-sm font-bold text-stone-900">
                                                {sc.title}
                                            </h3>
                                            <p className="mt-0.5 text-xs text-stone-500">
                                                {sc.author} ·{' '}
                                                {sc.pdf_page_count} trang (
                                                {sc.pdf_file_size})
                                            </p>
                                        </div>
                                    </div>
                                </ClientCard>
                            </button>
                        ))}
                    </div>
                </div>
            </section>

            <section
                aria-label="Phật học phổ thông và hoạt động thiện nguyện"
                className="grid grid-cols-1 gap-6 lg:grid-cols-12"
            >
                <div className="lg:col-span-7">
                    <ClientSectionHeader
                        eyebrow="Phật Học Phổ Thông"
                        title="Lời Phật Dạy & Ứng Dụng Tu Tập"
                        actionLabel="Hỏi đáp Phật pháp"
                        onAction={() => onNavigate('faq')}
                    />
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        {MOCK_BUDDHISM_POSTS.map((post) => (
                            <ClientCard
                                key={post.id}
                                className="flex h-full flex-col justify-between"
                            >
                                <div>
                                    <ClientBadge tone="amber" variant="light">
                                        {post.category_name}
                                    </ClientBadge>
                                    <h3 className="mt-2 line-clamp-2 text-sm font-bold text-stone-900">
                                        {post.title}
                                    </h3>
                                    <p className="mt-1.5 line-clamp-3 text-xs leading-relaxed text-stone-600">
                                        {post.excerpt}
                                    </p>
                                </div>
                                <div className="mt-3 border-t border-stone-100 pt-2 text-[11px] text-stone-500">
                                    {post.author_name} · {post.reading_time}
                                </div>
                            </ClientCard>
                        ))}
                    </div>
                </div>

                <div className="lg:col-span-5">
                    <ClientSectionHeader
                        eyebrow="Hạnh Nguyện Từ Bi"
                        title="Hoạt Động Thiện Nguyện Cộng Đồng"
                        actionLabel="Xem hình ảnh"
                        onAction={() => onNavigate('gallery')}
                    />
                    <div className="space-y-3">
                        {MOCK_CHARITY_ACTIVITIES.map((act) => (
                            <ClientCard key={act.id}>
                                <div className="flex items-start justify-between gap-2">
                                    <ClientBadge
                                        tone={
                                            act.status === 'completed'
                                                ? 'teal'
                                                : 'amber'
                                        }
                                        variant="light"
                                    >
                                        {act.status_label}
                                    </ClientBadge>
                                    <span className="text-xs text-stone-500">
                                        {act.event_date}
                                    </span>
                                </div>
                                <h3 className="mt-2 text-sm font-bold text-stone-900">
                                    {act.title}
                                </h3>
                                <p className="mt-1 text-xs text-stone-600">
                                    {act.summary}
                                </p>
                            </ClientCard>
                        ))}
                        <ClientButton
                            variant="soft"
                            fullWidth
                            onClick={() =>
                                onNavigate('volunteer-registration')
                            }
                        >
                            Phát tâm Tham gia Phụng sự Cộng đồng
                        </ClientButton>
                    </div>
                </div>
            </section>
        </div>
    );
}
