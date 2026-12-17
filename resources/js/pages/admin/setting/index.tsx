import { router, usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import { useSetting } from '@/features/admin/setting/hooks';
import type { SettingIndexPageProps } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SettingTable = lazy(
    () => import('@/features/admin/setting/components/SettingTable'),
);

export default function SettingIndex({
    settings,
    filters,
    urls,
}: SettingIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useSetting({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.settingTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.settingTitle')}
                    description={t('pageHeader.settingDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.settings') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={16} />}
                                onClick={() => router.visit(urls.create)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : undefined
                    }
                />

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <SettingTable
                            settings={settings}
                            filters={filters}
                            locale={locale}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </Suspense>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
