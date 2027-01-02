import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useState } from 'react';

import ClientArticleCard from '@/features/user/components/ClientArticleCard';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
    ClientDivider,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_COMMENTS, MOCK_NEWS } from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { newsCommentSchema } from '@/features/user/schemas/registrationSchemas';
import type { ClientCommentItem } from '@/features/user/types';
import {
    AppGroup,
    AppPaper,
    AppSimpleGrid,
    AppStack,
    EmptyState,
    OptimizedImage,
    SectionCard,
    TextareaField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export interface NewsDetailPageProps {
    slug?: string;
}

export function NewsDetailView({ slug: initialSlug }: NewsDetailPageProps = {}) {
    const { params, navigate } = useClientNavigation();
    const effectiveSlug = params.slug ?? initialSlug;
    const article =
        MOCK_NEWS.find((item) => item.slug === effectiveSlug) ?? MOCK_NEWS[0];

    const [liked, setLiked] = useState(false);
    const [comments, setComments] = useState<ClientCommentItem[]>(MOCK_COMMENTS);

    const commentForm = useClientValidatedForm({
        initialValues: { content: '' },
        schema: newsCommentSchema,
    });

    if (!article) {
        return (
            <ClientContainer size="lg">
                <EmptyState
                    title="Không tìm thấy bài viết"
                    description="Bài viết Phật sự không tồn tại hoặc đã được di chuyển."
                />
            </ClientContainer>
        );
    }

    const related = MOCK_NEWS.filter((n) => n.id !== article.id).slice(0, 3);

    const handleSubmitComment = commentForm.handleSubmit((data) => {
        setComments((prev) => {
            const nextId =
                prev.reduce((max, item) => Math.max(max, item.id), 0) + 1;
            const created: ClientCommentItem = {
                id: nextId,
                author_name: 'Phật tử Diệu Tâm',
                dharma_name: 'Diệu Tâm',
                avatar_text: 'DT',
                content: data.content,
                created_at: 'Vừa xong',
                likes: 0,
                status: 'approved',
            };
            return [created, ...prev];
        });
        commentForm.reset();
        notifications.show({
            title: 'Đã gửi bình luận',
            message: 'Cảm ơn quý Phật tử đã chia sẻ cảm niệm.',
            color: 'teal',
        });
    });

    return (
        <>
            <Head title={article.title} />

            <ClientContainer size="lg">
                <AppStack gap="xl">
                    <div>
                        <ClientButton
                            variant="ghost"
                            size="xs"
                            leftIcon={<Icon name="arrowLeft" size={14} />}
                            onClick={() => navigate('news')}
                        >
                            Quay lại danh sách Tin tức
                        </ClientButton>
                    </div>

                    <article aria-labelledby="news-article-heading">
                        <AppPaper
                            p={{ base: 'md', sm: 'xl' }}
                            radius="lg"
                            withBorder
                            className="border-stone-200/90 bg-white"
                        >
                            <AppStack gap="md">
                                <AppGroup gap="xs" wrap="wrap">
                                    <ClientBadge tone="amber" variant="filled">
                                        {article.category_name}
                                    </ClientBadge>
                                    <ClientBadge tone="stone" variant="light">
                                        {article.priority_label}
                                    </ClientBadge>
                                    {article.tags.map((tag) => (
                                        <ClientBadge
                                            key={tag}
                                            tone="teal"
                                            variant="outline"
                                        >
                                            #{tag}
                                        </ClientBadge>
                                    ))}
                                </AppGroup>

                                <AppTitle
                                    id="news-article-heading"
                                    order={1}
                                    className="text-2xl leading-snug font-bold text-stone-900 sm:text-3xl"
                                >
                                    {article.title}
                                </AppTitle>

                                <AppGroup
                                    justify="space-between"
                                    wrap="wrap"
                                    className="text-xs text-stone-500"
                                >
                                    <AppGroup gap="md">
                                        <span>
                                            Tác giả: {article.author_name}
                                        </span>
                                        <span aria-hidden="true">·</span>
                                        <span>
                                            Ngày đăng: {article.published_at}
                                        </span>
                                    </AppGroup>
                                    <AppGroup gap="md">
                                        <span>
                                            {article.view_count.toLocaleString(
                                                'vi-VN',
                                            )}{' '}
                                            lượt xem
                                        </span>
                                        <span>
                                            {article.comment_count} bình luận
                                        </span>
                                    </AppGroup>
                                </AppGroup>

                                <div className="overflow-hidden rounded-xl bg-stone-100">
                                    <OptimizedImage
                                        src={article.thumbnail}
                                        alt={article.title}
                                        width={1024}
                                        height={576}
                                        priority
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
                                    {article.content
                                        .split('\n\n')
                                        .map((para, idx) => (
                                            <p key={idx}>{para}</p>
                                        ))}
                                </div>

                                <ClientDivider />

                                <AppGroup justify="space-between" wrap="wrap">
                                    <AppGroup gap="xs">
                                        <ClientButton
                                            variant={liked ? 'primary' : 'soft'}
                                            size="xs"
                                            aria-pressed={liked}
                                            leftIcon={
                                                <Icon name="heart" size={14} />
                                            }
                                            onClick={() => setLiked(!liked)}
                                        >
                                            Hoan hỷ (
                                            {article.like_count +
                                                (liked ? 1 : 0)}
                                            )
                                        </ClientButton>
                                        <ClientButton
                                            variant="outline"
                                            size="xs"
                                            leftIcon={
                                                <Icon name="link" size={14} />
                                            }
                                            onClick={() =>
                                                notifications.show({
                                                    title: 'Đã sao chép liên kết',
                                                    message:
                                                        'Quý Phật tử có thể chia sẻ bài viết này.',
                                                    color: 'teal',
                                                })
                                            }
                                        >
                                            Chia sẻ ({article.share_count})
                                        </ClientButton>
                                    </AppGroup>
                                </AppGroup>
                            </AppStack>
                        </AppPaper>
                    </article>

                    {article.allow_comment && (
                        <SectionCard
                            title={`Cảm niệm & Bình luận (${comments.length})`}
                            description="Mời quý Phật tử chia sẻ cảm nhận trong tinh thần hòa ái, chánh ngữ."
                        >
                            <AppStack gap="md">
                                <form
                                    onSubmit={handleSubmitComment}
                                    noValidate
                                >
                                    <AppStack gap="xs">
                                        <TextareaField
                                            aria-label="Nội dung bình luận"
                                            placeholder="Viết lời chia sẻ hoặc câu hỏi của quý vị..."
                                            minRows={3}
                                            value={commentForm.values.content}
                                            error={commentForm.errors.content}
                                            aria-invalid={Boolean(
                                                commentForm.errors.content,
                                            )}
                                            onChange={(e) =>
                                                commentForm.setField(
                                                    'content',
                                                    e.currentTarget.value,
                                                )
                                            }
                                        />
                                        <AppGroup justify="flex-end">
                                            <ClientButton
                                                type="submit"
                                                variant="primary"
                                                size="sm"
                                                loading={
                                                    commentForm.isSubmitting
                                                }
                                            >
                                                Gửi bình luận
                                            </ClientButton>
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
                                                <ClientAvatar
                                                    size={36}
                                                    label={comment.author_name}
                                                >
                                                    {comment.avatar_text}
                                                </ClientAvatar>
                                                <div className="min-w-0 flex-1">
                                                    <AppGroup justify="space-between">
                                                        <AppText
                                                            size="sm"
                                                            fw={700}
                                                        >
                                                            {
                                                                comment.author_name
                                                            }
                                                            {comment.dharma_name
                                                                ? ` (${comment.dharma_name})`
                                                                : ''}
                                                        </AppText>
                                                        <AppText
                                                            size="xs"
                                                            c="dimmed"
                                                        >
                                                            {comment.created_at}
                                                        </AppText>
                                                    </AppGroup>
                                                    <AppText
                                                        size="sm"
                                                        mt={4}
                                                        className="text-stone-700"
                                                    >
                                                        {comment.content}
                                                    </AppText>
                                                    {comment.replies?.map(
                                                        (reply) => (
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
                                                                        {
                                                                            reply.author_name
                                                                        }
                                                                    </AppText>
                                                                    <AppText
                                                                        size="xs"
                                                                        c="dimmed"
                                                                    >
                                                                        {
                                                                            reply.created_at
                                                                        }
                                                                    </AppText>
                                                                </AppGroup>
                                                                <AppText
                                                                    size="xs"
                                                                    mt={4}
                                                                >
                                                                    {
                                                                        reply.content
                                                                    }
                                                                </AppText>
                                                            </div>
                                                        ),
                                                    )}
                                                </div>
                                            </div>
                                        </AppPaper>
                                    ))}
                                </AppStack>
                            </AppStack>
                        </SectionCard>
                    )}

                    <section aria-label="Bài viết Phật sự liên quan">
                        <ClientSectionHeader title="Bài viết Phật sự Liên quan" />
                        <AppSimpleGrid cols={{ base: 1, md: 3 }} spacing="md">
                            {related.map((item) => (
                                <ClientArticleCard
                                    key={item.id}
                                    item={item}
                                    onOpen={(a) =>
                                        navigate('news-detail', {
                                            slug: a.slug,
                                        })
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

export default function NewsDetailPage(props: NewsDetailPageProps) {
    return (
        <ClientPortalShell
            initialRoute="news-detail"
            initialParams={props.slug ? { slug: props.slug } : undefined}
        >
            <NewsDetailView {...props} />
        </ClientPortalShell>
    );
}
