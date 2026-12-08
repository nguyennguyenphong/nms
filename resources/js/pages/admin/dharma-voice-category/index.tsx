import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import {
    DharmaVoiceCategoryStats,
    DharmaVoiceCategoryTable,
} from '@/features/admin/dharma-voice-category/components';
import { useDharmaVoiceCategory } from '@/features/admin/dharma-voice-category/hooks';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryFilters,
    DharmaVoiceCategoryUrls,
    PaginatedData,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryIndexProps {
    categories: PaginatedData<DharmaVoiceCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: DharmaVoiceCategoryFilters;
    urls: DharmaVoiceCategoryUrls & { create: string };
}

export default function DharmaVoiceCategoryIndex({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: DharmaVoiceCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useDharmaVoiceCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.dharmaVoicesCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryTitle')}
                    description={t('pageHeader.dharmaVoiceCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.dharmaVoiceCategories') },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            aria-label={t('actions.create')}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <DharmaVoiceCategoryStats
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <DharmaVoiceCategoryTable
                        categories={categories}
                        filters={filters}
                        locale={locale}
                        search={index.search}
                        fetching={index.fetching}
                        hasActiveFilters={index.hasActiveFilters}
                        onSearchChange={index.setSearch}
                        onSearch={index.searchCategories}
                        onClearFilters={index.resetFilters}
                        onSortChange={index.changeSort}
                        onPageChange={index.changePage}
                        onRecordsPerPageChange={index.changeRecordsPerPage}
                        onEdit={index.navigateToDetail}
                        onDelete={index.navigateToDelete}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
