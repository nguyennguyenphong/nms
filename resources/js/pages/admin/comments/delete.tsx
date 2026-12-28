import { useForm } from '@inertiajs/react';
import { useState } from 'react';

import type { CommentDeleteProps } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

export default function CommentDelete({ item, urls }: CommentDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});
    const rawContent = String(item.content ?? `#${item.id}`);
    const displayTitle =
        rawContent.length > 80 ? `${rawContent.slice(0, 80)}...` : rawContent;

    function removeComment() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('comments.deletePageTitle')}>
            <AppStack>
                <PageHeader
                    title={t('comments.deletePageTitle')}
                    description={displayTitle}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.comments'),
                            href: urls.index,
                        },
                        { label: displayTitle, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('comments.deletePageTitle')}
                    >
                        {t('overlay.modal.deleteMessage', {
                            name: displayTitle,
                        })}
                    </FeedbackAlert>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', {
                    name: displayTitle,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeComment}
            />
        </AdminLayout>
    );
}
