import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import GalleryCategoryTable from '@/features/admin/temple-gallery-category/components/GalleryCategoryTable';
import TempleGalleryCategoryStats from '@/features/admin/temple-gallery-category/components/TempleGalleryCategoryStats';
import useTempleGalleryCategory from '@/features/admin/temple-gallery-category/hooks/useTempleGalleryCategory';
import type {
    GalleryCategory,
    GalleryCategoryFilters,
    GalleryCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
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

export default function GalleryCategoryIndex({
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
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryTitle')}
                    description={t('pageHeader.templeGalleryCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.galleryCategories') },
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

                <TempleGalleryCategoryStats
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <GalleryCategoryTable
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
