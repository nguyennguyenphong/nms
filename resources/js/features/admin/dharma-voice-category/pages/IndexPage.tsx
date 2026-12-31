import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useDharmaVoiceCategory } from '@/features/admin/dharma-voice-category/hooks';
import type {
    DharmaVoiceCategory,
    DharmaVoiceCategoryFilters,
    DharmaVoiceCategoryUrls,
    PaginatedData,
} from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceCategoryIndexProps {
    categories: PaginatedData<DharmaVoiceCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: DharmaVoiceCategoryFilters;
    urls: DharmaVoiceCategoryUrls;
}

const DharmaVoiceCategoryStats = lazy(
    () =>
        import(
            '@/features/admin/dharma-voice-category/components/DharmaVoiceCategoryStats'
        ),
);

const DharmaVoiceCategoryTable = lazy(
    () =>
        import(
            '@/features/admin/dharma-voice-category/components/DharmaVoiceCategoryTable'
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.dharmaVoiceCategoryTitle')}
                    description={t('pageHeader.dharmaVoiceCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.dharmaVoiceCategories',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <DharmaVoiceCategoryStats
                        locale={locale}
                        totalCategories={totalCategories}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <DharmaVoiceCategoryTable
                            categories={categories}
                            filters={filters}
                            search={index.search}
                            fetching={index.fetching}
                            hasActiveFilters={index.hasActiveFilters}
                            onSearchChange={index.setSearch}
                            onSearchSubmit={index.handleSearchSubmit}
                            onResetFilters={index.handleResetFilters}
                            onSortChange={index.handleSortChange}
                            onPageChange={index.handlePageChange}
                            onRecordsPerPageChange={
                                index.handleRecordsPerPageChange
                            }
                            onEdit={index.navigateToDetail}
                            onDelete={index.navigateToDelete}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
