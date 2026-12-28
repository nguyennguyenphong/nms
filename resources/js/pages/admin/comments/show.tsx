import { lazy } from 'react';

import { CommentReplySection } from '@/features/admin/comments/components/CommentForm/components';
import type { CommentShowProps } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection } from '@/shared/ui';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const CommentForm = lazy(
    () =>
        import('@/features/admin/comments/components/CommentForm/CommentForm'),
);

export default function CommentShow({
    item,
    userOptions,
    targetTypeOptions,
    urls,
}: CommentShowProps) {
    const { t } = useTranslation();
    const rawContent = String(item.content ?? `#${item.id}`);
    const displayTitle =
        rawContent.length > 80 ? `${rawContent.slice(0, 80)}...` : rawContent;

    return (
        <AdminLayout title={displayTitle}>
            <AppStack>
                <PageHeader
                    title={displayTitle}
                    description={t('pageHeader.commentsShowDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.comments'),
                            href: urls.index,
                        },
                        { label: displayTitle },
                    ]}
                />

                <LazySection height={360}>
                    <AppStack>
                        <CommentForm
                            item={item}
                            userOptions={userOptions}
                            targetTypeOptions={targetTypeOptions}
                            actionUrl={urls.update}
                            cancelUrl={urls.index}
                            deleteConfirmationUrl={urls.deleteConfirmation}
                            method="put"
                        />
                        <CommentReplySection
                            item={item}
                            replyUrl={urls.reply}
                        />
                    </AppStack>
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
