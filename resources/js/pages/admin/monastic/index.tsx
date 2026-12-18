import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import type { MonasticIndexPageProps } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const MonasticStats = lazy(
    () => import('@/features/admin/monastic/components/MonasticStats'),
);

const MonasticTable = lazy(
    () => import('@/features/admin/monastic/components/MonasticTable'),
);

export default function MonasticIndex({
    monastics,
    totalRecords,
    totalCurrent,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: MonasticIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.monastics')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.monasticTitle')}
                    description={t('pageHeader.monasticDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.monastics') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                onClick={() => router.visit(urls.create!)}
                                leftSection={<Icon name="plus" size={16} />}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
                />

                <LazySection height={104}>
                    <MonasticStats
                    locale={locale}
                    totalRecords={totalRecords}
                    totalCurrent={totalCurrent}
                    totalHidden={totalHidden}
                    totalDeletedData={totalDeletedData}
                />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <MonasticTable
                        monastics={monastics}
                        filters={filters}
                        locale={locale}
                        indexUrl={urls.index}
                    />
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
