import { Stack } from '@mantine/core';

import TempleNotificationTemplateForm from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/TempleNotificationTemplateForm';
import type {
    SelectOption,
    TemplateUrls,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNotificationTemplateCreateProps {
    channels: SelectOption[];
    usedChannels: string[];
    urls: TemplateUrls & { store: string };
}

export default function TempleNotificationTemplateCreate({
    channels,
    usedChannels,
    urls,
}: TempleNotificationTemplateCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createNotificationTemplateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationTemplateCreateTitle')}
                    description={t('pageHeader.templeNotificationTemplateCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeNotificationTemplate'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createTempleNotificationTemplate') },
                    ]}
                />

                <TempleNotificationTemplateForm
                    channels={channels}
                    usedChannels={usedChannels}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
