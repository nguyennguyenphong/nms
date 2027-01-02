import { lazy } from 'react';

import type { ActivityLogDetail } from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export interface ActivityLogShowProps {
    item: ActivityLogDetail;
    urls: {
        index: string;
    };
}

const ActivityLogDetailView = lazy(
    () =>
        import(
            '@/features/admin/activity-log/components/ActivityLogDetailView'
        ),
);

export default function ShowPage({ item, urls }: ActivityLogShowProps) {
    const { t } = useTranslation();
    const label = `#${item.id} - ${item.module}.${item.action}`;

    return (
        <AdminLayout title={label}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.activityLogDetailTitle')}
                    description={t('pageHeader.activityLogDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.activityLogs'),
                            href: urls.index,
                        },
                        { label },
                    ]}
                />

                <LazySection height={360}>
                    <ActivityLogDetailView item={item} backUrl={urls.index} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
