import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useState, type SyntheticEvent } from 'react';

import ClientArticleCard from '@/features/user/components/ClientArticleCard';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientDivider,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_COMMENTS, MOCK_NEWS } from '@/features/user/data/mockPortalData';
import type { ClientCommentItem } from '@/features/user/types';
import {
    AppBadge,
    AppButton,
    AppGroup,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    OptimizedImage,
    SectionCard,
    TextareaField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function NewsDetailView() {
    const { params, navigate } = useClientNavigation();
    const article =
        MOCK_NEWS.find((item) => item.slug === params.slug) ?? MOCK_NEWS[0]!;

    const [liked, setLiked] = useState(false);
    const [comments, setComments] = useState<ClientCommentItem[]>(MOCK_COMMENTS);
    const [newComment, setNewComment] = useState('');

    const related = MOCK_NEWS.filter((n) => n.id !== article.id).slice(0, 3);

    const handleSubmitComment = (event: SyntheticEvent) => {
        event.preventDefault();
        if (!newComment.trim()) return;
        const created: ClientCommentItem = {
            id: Date.now(),
            author_name: 'Phật tử Diệu Tâm',
            dharma_name: 'Diệu Tâm',
            avatar_text: 'DT',
            content: newComment.trim(),
            created_at: 'Vừa xong',
            likes: 0,
            status: 'approved',
        };
        setComments([created, ...comments]);
        setNewComment('');
        notifications.show({
            title: 'Đã gửi bình luận',
            message: 'Cảm ơn quý Phật tử đã chia sẻ cảm niệm.',
            color: 'teal',
        });
    };

    return (
        <>
            <Head title={article.title} />

            <ClientContainer size="lg">
                <AppStack gap="xl">
                    <div>
                        <AppButton
                            variant="subtle"
                            color="gray"
                            size="xs"
                            leftSection={<Icon name="arrowLeft" size={14} />}
                            onClick={() => navigate('news')}
                        >
                            Quay lại danh sách Tin tức
                        </AppButton>
                    </div>

                    <AppPaper
                        p={{ base: 'md', sm: 'xl' }}
                        radius="lg"
                        withBorder
                        className="border-stone-200/90 bg-white"
                    >
                        <AppStack gap="md">
                            <AppGroup gap="xs" wrap="wrap">
                                <AppBadge color="amber" variant="filled">
                                    {article.category_name}
                                </AppBadge>
                                <AppBadge color="gray" variant="light">
                                    {article.priority_label}
                                </AppBadge>
                                {article.tags.map((tag) => (
                                    <AppBadge key={tag} color="teal" variant="outline">
                                        #{tag}
                                    </AppBadge>
                                ))}
                            </AppGroup>

                            <AppTitle
                                order={1}
                                className="text-2xl leading-snug font-bold text-stone-900 sm:text-3xl"
                            >
                                {article.title}
                            </AppTitle>

                            <AppGroup justify="space-between" wrap="wrap" className="text-xs text-stone-500">
                                <AppGroup gap="md">
                                    <span>Tác giả: {article.author_name}</span>
                                    <span>·</span>
                                    <span>Ngày đăng: {article.published_at}</span>
                                </AppGroup>
                                <AppGroup gap="md">
                                    <span>{article.view_count.toLocaleString('vi-VN')} lượt xem</span>
                                    <span>{article.comment_count} bình luận</span>
                                </AppGroup>
                            </AppGroup>

                            <div className="overflow-hidden rounded-xl bg-stone-100">
                                <OptimizedImage
                                    src={article.thumbnail}
                                    alt={article.title}
                                    width={1024}
                                    height={576}
                                    className="max-h-105 w-full object-cover"
                                />
                            </div>

                            <AppText
                                size="md"
                                fw={600}
                                className="rounded-lg bg-amber-50/70 p-4 leading-relaxed text-stone-800"
                            >
                                {article.summary}
                            </AppText>

                            <div className="space-y-4 text-base leading-relaxed text-stone-800">
                                {article.content.split('\n\n').map((para, idx) => (
                                    <p key={idx}>{para}</p>
                                ))}
                            </div>

                            <ClientDivider />

                            <AppGroup justify="space-between" wrap="wrap">
                                <AppGroup gap="xs">
                                    <AppButton
                                        variant={liked ? 'filled' : 'light'}
                                        color="amber"
                                        size="xs"
                                        leftSection={<Icon name="heart" size={14} />}
                                        onClick={() => setLiked(!liked)}
                                    >
                                        Hoan hỷ ({article.like_count + (liked ? 1 : 0)})
                                    </AppButton>
                                    <AppButton
                                        variant="light"
                                        color="gray"
                                        size="xs"
                                        leftSection={<Icon name="link" size={14} />}
                                        onClick={() =>
                                            notifications.show({
                                                title: 'Đã sao chép liên kết',
                                                message: 'Quý Phật tử có thể chia sẻ bài viết này.',
                                                color: 'teal',
                                            })
                                        }
                                    >
                                        Chia sẻ ({article.share_count})
                                    </AppButton>
                                </AppGroup>
                            </AppGroup>
                        </AppStack>
                    </AppPaper>

                    {/* Comments Section (comments module) */}
                    {article.allow_comment && (
                        <SectionCard
                            title={`Cảm niệm & Bình luận (${comments.length})`}
                            description="Mời quý Phật tử chia sẻ cảm nhận trong tinh thần hòa ái, chánh ngữ."
                        >
                            <AppStack gap="md">
                                <form onSubmit={handleSubmitComment}>
                                    <AppStack gap="xs">
                                        <TextareaField
                                            placeholder="Viết lời chia sẻ hoặc câu hỏi của quý vị..."
                                            minRows={3}
                                            value={newComment}
                                            onChange={(e) =>
                                                setNewComment(e.currentTarget.value)
                                            }
                                        />
                                        <AppGroup justify="flex-end">
                                            <AppButton type="submit" color="amber" size="sm">
                                                Gửi bình luận
                                            </AppButton>
                                        </AppGroup>
                                    </AppStack>
                                </form>

                                <AppStack gap="sm">
                                    {comments.map((comment) => (
                                        <AppPaper
                                            key={comment.id}
                                            p="md"
                                            radius="md"
                                            withBorder
                                            className="border-stone-200/80 bg-stone-50/50"
                                        >
                                            <div className="flex items-start gap-3">
                                                <ClientAvatar size={36}>
                                                    {comment.avatar_text}
                                                </ClientAvatar>
                                                <div className="min-w-0 flex-1">
                                                    <AppGroup justify="space-between">
                                                        <AppText size="sm" fw={700}>
                                                            {comment.author_name}
                                                            {comment.dharma_name
                                                                ? ` (${comment.dharma_name})`
                                                                : ''}
                                                        </AppText>
                                                        <AppText size="xs" c="dimmed">
                                                            {comment.created_at}
                                                        </AppText>
                                                    </AppGroup>
                                                    <AppText size="sm" mt={4} className="text-stone-700">
                                                        {comment.content}
                                                    </AppText>
                                                    {comment.replies?.map((reply) => (
                                                        <div
                                                            key={reply.id}
                                                            className="mt-3 rounded-lg border border-amber-200/70 bg-white p-3"
                                                        >
                                                            <AppGroup justify="space-between">
                                                                <AppText
                                                                    size="xs"
                                                                    fw={700}
                                                                    className="text-amber-900"
                                                                >
                                                                    {reply.author_name}
                                                                </AppText>
                                                                <AppText size="xs" c="dimmed">
                                                                    {reply.created_at}
                                                                </AppText>
                                                            </AppGroup>
                                                            <AppText size="xs" mt={4}>
                                                                {reply.content}
                                                            </AppText>
                                                        </div>
                                                    ))}
                                                </div>
                                            </div>
                                        </AppPaper>
                                    ))}
                                </AppStack>
                            </AppStack>
                        </SectionCard>
                    )}

                    {/* Related Articles */}
                    <section>
                        <ClientSectionHeader title="Bài viết Phật sự Liên quan" />
                        <AppSimpleGrid cols={{ base: 1, md: 3 }} spacing="md">
                            {related.map((item) => (
                                <ClientArticleCard
                                    key={item.id}
                                    item={item}
                                    onOpen={(a) =>
                                        navigate('news-detail', { slug: a.slug })
                                    }
                                />
                            ))}
                        </AppSimpleGrid>
                    </section>
                </AppStack>
            </ClientContainer>
        </>
    );
}

import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function NewsDetailPage() {
    return (
        <ClientPortalShell initialRoute="news-detail">
            <NewsDetailView />
        </ClientPortalShell>
    );
}
