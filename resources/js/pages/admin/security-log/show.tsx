import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type { SecurityLogDetail } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface SecurityLogShowProps {
    item: SecurityLogDetail;
    urls: {
        list: string;
    };
}

const SecurityLogDetailView = lazy(
    () => import('@/features/admin/security-log/components/SecurityLogDetailView'),
);

export default function SecurityLogShow({ item, urls }: SecurityLogShowProps) {
    const { t } = useTranslation();
    const label = `#${item.id} - ${item.event_type}`;

    return (
        <AdminLayout title={label}>
            <AppStack>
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

                <LazySection height={360}>
                    <SecurityLogDetailView item={item} backUrl={urls.list} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
