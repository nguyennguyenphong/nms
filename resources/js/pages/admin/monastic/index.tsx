import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import MonasticStats from '@/features/admin/monastic/components/MonasticStats';
import MonasticTable from '@/features/admin/monastic/components/MonasticTable';
import type { MonasticIndexPageProps } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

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
            <Stack gap="md">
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

                <MonasticStats
                    locale={locale}
                    totalRecords={totalRecords}
                    totalCurrent={totalCurrent}
                    totalHidden={totalHidden}
                    totalDeletedData={totalDeletedData}
                />

                <SectionCard padding="md">
                    <MonasticTable
                        monastics={monastics}
                        filters={filters}
                        locale={locale}
                        indexUrl={urls.index}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
