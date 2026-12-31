import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import useTempleGallery from '@/features/admin/temple-gallery/hooks/useTempleGallery';
import type {
    PaginatedData,
    TempleGallery,
    TempleGalleryFilters,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

export interface TempleGalleryIndexProps {
    galleries: PaginatedData<TempleGallery>;
    totalGalleries: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: TempleGalleryFilters;
    urls: TempleGalleryUrls & { create?: string };
}

const TempleGalleryStats = lazy(
    () =>
        import(
            '@/features/admin/temple-gallery/components/TempleGalleryStats'
        ),
);

const GalleryTable = lazy(
    () => import('@/features/admin/temple-gallery/components/GalleryTable'),
);

export default function TempleGalleryIndexPage({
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
                    actions={<AdminCreateButton href={urls.create} />}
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
                            onSortChange={(sortBy, dir) =>
                                index.handleSortChange(sortBy, dir)
                            }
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
