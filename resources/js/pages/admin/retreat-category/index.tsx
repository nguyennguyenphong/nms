import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import RetreatCategoryStats from '@/features/admin/retreat-category/components/RetreatCategoryStats';
import RetreatCategoryTable from '@/features/admin/retreat-category/components/RetreatCategoryTable';
import useRetreatCategory from '@/features/admin/retreat-category/hooks/useRetreatCategory';
import type {
    PaginatedData,
    RetreatCategory,
    RetreatCategoryFilters,
    RetreatCategoryUrls,
} from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface RetreatCategoryIndexProps {
    categories: PaginatedData<RetreatCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: RetreatCategoryFilters;
    urls: RetreatCategoryUrls & { create: string };
}

export default function RetreatCategoryIndex({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: RetreatCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useRetreatCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.retreatsCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.retreatCategoryTitle')}
                    description={t('pageHeader.retreatCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreatCategories') },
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

                <RetreatCategoryStats
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <RetreatCategoryTable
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
