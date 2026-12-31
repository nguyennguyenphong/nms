import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import useTempleGalleryCategory from '@/features/admin/temple-gallery-category/hooks/useTempleGalleryCategory';
import type {
    GalleryCategory,
    GalleryCategoryFilters,
    GalleryCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AdminCreateButton, AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface GalleryCategoryIndexProps {
    categories: PaginatedData<GalleryCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: GalleryCategoryFilters;
    urls: GalleryCategoryUrls & { create: string };
}

const TempleGalleryCategoryStats = lazy(
    () =>
        import(
            '@/features/admin/temple-gallery-category/components/TempleGalleryCategoryStats'
        ),
);

const GalleryCategoryTable = lazy(
    () =>
        import(
            '@/features/admin/temple-gallery-category/components/GalleryCategoryTable'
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
}: GalleryCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleGalleryCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.galleryCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryTitle')}
                    description={t('pageHeader.templeGalleryCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.galleryCategories') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleGalleryCategoryStats
                        locale={locale}
                        totalCategories={totalCategories}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <GalleryCategoryTable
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
