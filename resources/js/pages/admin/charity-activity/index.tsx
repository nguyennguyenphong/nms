import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useCharityActivity } from '@/features/admin/charity-activity/hooks';
import type {
    CharityActivity,
    CharityActivityFilters,
    CharityActivityUrls,
    PaginatedData,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface CharityActivityIndexProps {
    activities: PaginatedData<CharityActivity>;
    totalActivities: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: CharityActivityFilters;
    urls: CharityActivityUrls & { create: string };
}

const CharityActivityStats = lazy(
    () => import('@/features/admin/charity-activity/components/CharityActivityStats'),
);

const CharityActivityTable = lazy(
    () => import('@/features/admin/charity-activity/components/CharityActivityTable'),
);

export default function CharityActivityIndex({
    activities,
    totalActivities,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: CharityActivityIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchActivities,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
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
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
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
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchActivities}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
