import { useForm } from '@inertiajs/react';
import { useState, type ReactNode } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import AppStack from '@/shared/ui/layout/AppStack';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

export interface AdminResourceDeletePageProps {
    headTitle?: string;
    pageTitle: string;
    pageDescription?: string;
    moduleLabel: string;
    itemLabel: string;
    itemDescription?: string | null;
    alertTitle?: string;
    alertMessage?: ReactNode;
    confirmTitle?: string;
    confirmMessage?: string;
    details?: ReactNode;
    urls: {
        index: string;
        show?: string | null;
        delete: string;
    };
}

export default function AdminResourceDeletePage({
    headTitle,
    pageTitle,
    pageDescription,
    moduleLabel,
    itemLabel,
    itemDescription,
    alertTitle,
    alertMessage,
    confirmTitle,
    confirmMessage,
    details,
    urls,
}: AdminResourceDeletePageProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function handleDelete() {
        if (form.processing) {
            return;
        }
        form.delete(urls.delete);
    }

    const resolvedAlertMessage =
        alertMessage ??
        t('overlay.modal.deleteMessage', {
            name: itemLabel,
        });

    const resolvedConfirmMessage =
        confirmMessage ??
        t('overlay.modal.deleteMessage', {
            name: itemLabel,
        });

    return (
        <AdminLayout title={headTitle ?? pageTitle}>
            <AppStack>
                <PageHeader
                    title={pageTitle}
                    description={pageDescription ?? itemLabel}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: moduleLabel, href: urls.index },
                        ...(urls.show
                            ? [{ label: itemLabel, href: urls.show }]
                            : [{ label: itemLabel }]),
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={details ? undefined : itemLabel}
                    description={
                        details ? undefined : itemDescription || undefined
                    }
                >
                    <AppStack gap="sm">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={alertTitle ?? pageTitle}
                        >
                            {resolvedAlertMessage}
                        </FeedbackAlert>
                        {details}
                    </AppStack>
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
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
                title={confirmTitle ?? t('overlay.modal.deleteTitle')}
                message={resolvedConfirmMessage}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
            />
        </AdminLayout>
    );
}
