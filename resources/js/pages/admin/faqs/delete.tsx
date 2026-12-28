import { useForm } from '@inertiajs/react';
import { useState } from 'react';

import type { FaqDeleteProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

export default function FaqDelete({ item, urls }: FaqDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});
    const displayTitle = String(item.question ?? `#${item.id}`);

    function removeFaq() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('faqs.deletePageTitle')}>
            <AppStack>
                <PageHeader
                    title={t('faqs.deletePageTitle')}
                    description={displayTitle}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.faqs'),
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
                        title={t('faqs.deletePageTitle')}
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
                onConfirm={removeFaq}
            />
        </AdminLayout>
    );
}
