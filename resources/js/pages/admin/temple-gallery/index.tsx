import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import useTempleGallery from '@/features/admin/temple-gallery/hooks/useTempleGallery';
import type {
    PaginatedData,
    TempleGallery,
    TempleGalleryFilters,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleGalleryIndexProps {
    galleries: PaginatedData<TempleGallery>;
    totalGalleries: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: TempleGalleryFilters;
    urls: TempleGalleryUrls & { create: string };
}

const TempleGalleryStats = lazy(
    () => import('@/features/admin/temple-gallery/components/TempleGalleryStats'),
);

const GalleryTable = lazy(
    () => import('@/features/admin/temple-gallery/components/GalleryTable'),
);

export default function TempleGalleryIndex({
    galleries,
    totalGalleries,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: TempleGalleryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleGallery({
        filters,
        indexUrl: urls.index,
        currentPage: galleries.current_page,
    });

    return (
        <AdminLayout title={t('pageHeader.templeGalleryTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeGalleryTitle')}
                    description={t('pageHeader.templeGalleryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeGallery') },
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

                <LazySection height={104}>
                    <TempleGalleryStats
                    totalGalleries={totalGalleries}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeleted}
                />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <GalleryTable
                        galleries={galleries}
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
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
