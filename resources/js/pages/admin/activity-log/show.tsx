import { Stack } from '@mantine/core';

import ActivityLogDetailView from '@/features/admin/activity-log/components/ActivityLogDetailView';
import type { ActivityLogDetail } from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface ActivityLogShowProps {
    item: ActivityLogDetail;
    urls: {
        index: string;
    };
}

export default function ActivityLogShow({ item, urls }: ActivityLogShowProps) {
    const { t } = useTranslation();
    const label = `#${item.id} - ${item.module}.${item.action}`;

    return (
        <AdminLayout title={label}>
            <Stack gap="md">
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

                <ActivityLogDetailView item={item} backUrl={urls.index} />
            </Stack>
        </AdminLayout>
    );
}
