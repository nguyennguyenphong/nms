import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { useSetting } from '@/features/admin/setting/hooks';
import type { SettingIndexPageProps } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SettingTable = lazy(
    () => import('@/features/admin/setting/components/SettingTable'),
);

export default function IndexPage({
    settings,
    filters,
    urls,
}: SettingIndexPageProps) {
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
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <SettingTable
                            settings={settings}
                            filters={filters}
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
                    </LazySection>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
