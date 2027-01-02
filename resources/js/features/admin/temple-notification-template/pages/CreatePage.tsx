import { lazy } from 'react';

import type {
    SelectOption,
    TemplateUrls,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleNotificationTemplateCreateProps {
    channels: SelectOption[];
    usedChannels: string[];
    urls: TemplateUrls & { store: string };
}

const TempleNotificationTemplateForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/TempleNotificationTemplateForm'
        ),
);

export default function TempleNotificationTemplateCreatePage({
    channels,
    usedChannels,
    urls,
}: TempleNotificationTemplateCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.createNotificationTemplateTitle')}
        >
            <AppStack>
                <PageHeader
                    title={t(
                        'pageHeader.templeNotificationTemplateCreateTitle',
                    )}
                    description={t(
                        'pageHeader.templeNotificationTemplateCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationTemplate',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleNotificationTemplate',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <TempleNotificationTemplateForm
                        channels={channels}
                        usedChannels={usedChannels}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
