import { useForm } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useState } from 'react';

import type {
    Retreat,
    RetreatUrls,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface RetreatDeleteProps {
    item: Retreat;
    urls: RetreatUrls & { delete: string };
}

export default function RetreatDelete({ item, urls }: RetreatDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeRetreat() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.deleteRetreatTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.deleteRetreatTitle')}
                    description={t('pageHeader.deleteRetreatDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreat'), href: urls.index },
                        { label: item.retreat_name },
                    ]}
                />

                <SectionCard>
                    <AppStack gap="sm">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.deleteRetreatTitle')}
                        >
                            {t('pageHeader.deleteRetreatDescription')}
                        </FeedbackAlert>
                        <AppText size="sm" c="dimmed">
                            {t('retreat.retreatName')}: <strong>{item.retreat_name}</strong>
                        </AppText>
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
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.retreat_name })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeRetreat}
            />
        </AdminLayout>
    );
}
