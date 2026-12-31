import { lazy } from 'react';

import { useCharityActivity } from '@/features/admin/charity-activity/hooks';
import type {
    CharityActivity,
    CharityActivityFilters,
    CharityActivityUrls,
    PaginatedData,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface CharityActivityIndexProps {
    activities: PaginatedData<CharityActivity>;
    totalActivities: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: CharityActivityFilters;
    urls: CharityActivityUrls;
}

const CharityActivityStats = lazy(
    () =>
        import(
            '@/features/admin/charity-activity/components/CharityActivityStats'
        ),
);

const CharityActivityTable = lazy(
    () =>
        import(
            '@/features/admin/charity-activity/components/CharityActivityTable'
        ),
);

export default function IndexPage({
    activities,
    totalActivities,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: CharityActivityIndexProps) {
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
    } = useCharityActivity({
        filters,
        indexUrl: urls.index,
        currentPage: activities.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.charityActivitiesList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.charityActivityTitle')}
                    description={t('pageHeader.charityActivityDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.charityActivity') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <CharityActivityStats
                        totalActivities={totalActivities}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeleted}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <CharityActivityTable
                            activities={activities}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onPageChange={handlePageChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
