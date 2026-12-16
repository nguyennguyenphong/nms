import { Stack } from '@mantine/core';

import SecurityLogDetailView from '@/features/admin/security-log/components/SecurityLogDetailView';
import type { SecurityLogDetail } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface SecurityLogShowProps {
    item: SecurityLogDetail;
    urls: {
        list: string;
    };
}

export default function SecurityLogShow({ item, urls }: SecurityLogShowProps) {
    const { t } = useTranslation();
    const label = `#${item.id} - ${item.event_type}`;

    return (
        <AdminLayout title={label}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.securityLogDetailTitle')}
                    description={t('pageHeader.securityLogDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.securityLogs'),
                            href: urls.list,
                        },
                        { label },
                    ]}
                />

                <SecurityLogDetailView item={item} backUrl={urls.list} />
            </Stack>
        </AdminLayout>
    );
}
