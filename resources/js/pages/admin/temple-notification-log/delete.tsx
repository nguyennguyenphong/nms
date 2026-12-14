import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    LogUrls,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface TempleNotificationLogDeleteProps {
    item: TempleNotificationLog;
    urls: LogUrls & { delete: string };
}

export default function TempleNotificationLogDelete({
    item,
    urls,
}: TempleNotificationLogDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});
    const displayName = item.recipient_email || item.recipient_phone || `#${item.id}`;

    function removeLog() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('layout.sidebar.deleteNotificationLogTitle', { name: displayName })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationLogDeleteTitle')}
                    description={t('pageHeader.templeNotificationLogDeleteDescription', {
                        name: displayName,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeNotificationLog'),
                            href: urls.index,
                        },
                        { label: displayName },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.templeNotificationLogDeleteTitle')}
                    >
                        {t('pageHeader.templeNotificationLogDeleteDescription', {
                            name: displayName,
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
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: displayName })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeLog}
            />
        </AdminLayout>
    );
}
