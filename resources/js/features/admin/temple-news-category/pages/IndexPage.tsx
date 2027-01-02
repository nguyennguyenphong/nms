import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import useTempleNewsCategory from '@/features/admin/temple-news-category/hooks/useTempleNewsCategory';
import type {
    NewsCategory,
    NewsCategoryFilters,
    NewsCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AdminCreateButton, AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NewsCategoryIndexProps {
    categories: PaginatedData<NewsCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: NewsCategoryFilters;
    urls: NewsCategoryUrls & { create: string };
}

const TempleNewsCategoryStats = lazy(
    () =>
        import(
            '@/features/admin/temple-news-category/components/TempleNewsCategoryStats'
        ),
);

const NewsCategoryTable = lazy(
    () =>
        import(
            '@/features/admin/temple-news-category/components/NewsCategoryTable'
        ),
);

export default function IndexPage({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: NewsCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleNewsCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.newsCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsCategoryTitle')}
                    description={t('pageHeader.templeNewsCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.newsCategories') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleNewsCategoryStats
                        locale={locale}
                        totalCategories={totalCategories}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <NewsCategoryTable
                            categories={categories}
                            filters={filters}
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
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
