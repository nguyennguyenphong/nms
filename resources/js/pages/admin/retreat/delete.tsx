import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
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
        <AdminLayout title={t('retreat.deleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('retreat.deleteTitle')}
                    description={t('retreat.deleteDescription', { name: item.retreat_name })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('layout.sidebar.retreatsList'), href: urls.index },
                        { label: item.retreat_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="sm">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('retreat.deleteTitle')}
                        >
                            {t('retreat.deleteDescription', { name: item.retreat_name })}
                        </FeedbackAlert>
                        <AppText size="sm" c="dimmed">
                            {t('retreat.retreatName')}: <strong>{item.retreat_name}</strong>
                        </AppText>
                    </Stack>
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
            </Stack>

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
