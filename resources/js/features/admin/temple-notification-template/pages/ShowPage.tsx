import { lazy } from 'react';

import type {
    SelectOption,
    TemplateUrls,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleNotificationTemplateShowProps {
    item: TempleNotificationTemplate;
    channels: SelectOption[];
    usedChannels: string[];
    urls: TemplateUrls & { update: string; deleteConfirmation: string };
}

const TempleNotificationTemplateForm = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/TempleNotificationTemplateForm'
        ),
);

export default function TempleNotificationTemplateShowPage({
    item,
    channels,
    usedChannels,
    urls,
}: TempleNotificationTemplateShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showNotificationTemplateTitle', {
                name: item.name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNotificationTemplateTitle')}
                    description={t(
                        'pageHeader.templeNotificationTemplateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationTemplate',
                            ),
                            href: urls.index,
                        },
                        { label: item.name },
                    ]}
                />

                <LazySection height={360}>
                    <TempleNotificationTemplateForm
                        item={item}
                        channels={channels}
                        usedChannels={usedChannels}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
