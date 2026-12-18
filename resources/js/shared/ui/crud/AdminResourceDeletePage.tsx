import { useForm } from '@inertiajs/react';
import AppStack from '@/shared/ui/layout/AppStack';
import { useState } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface AdminResourceDeletePageProps {
    pageTitle: string;
    moduleLabel: string;
    itemLabel: string;
    itemDescription?: string | null;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function AdminResourceDeletePage({
    pageTitle,
    moduleLabel,
    itemLabel,
    itemDescription,
    urls,
}: AdminResourceDeletePageProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function handleDelete() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={pageTitle}>
            <AppStack>
                <PageHeader
                    title={pageTitle}
                    description={itemLabel}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: moduleLabel, href: urls.index },
                        { label: itemLabel, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={itemLabel}
                    description={itemDescription || undefined}
                >
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={pageTitle}
                    >
                        {itemLabel}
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
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
                title={pageTitle}
                message={itemLabel}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
            />
        </AdminLayout>
    );
}
