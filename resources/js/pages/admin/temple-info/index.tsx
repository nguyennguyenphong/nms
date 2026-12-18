import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type { TempleInfoPageProps } from '@/features/admin/temple-info/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleInfoForm = lazy(
    () => import('@/features/admin/temple-info/components/TempleInfoForm/TempleInfoForm'),
);

export default function TempleInfoIndex({ item, urls }: TempleInfoPageProps) {
    const { t } = useTranslation();
    const actionUrl = item && urls.update ? urls.update : urls.store;

    return (
        <AdminLayout title={t('layout.sidebar.templeInformation')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeInfoTitle')}
                    description={t('pageHeader.templeInfoDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeInfo') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleInfoForm item={item} actionUrl={actionUrl} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
