import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import useRetreat from '@/features/admin/retreat/hooks/useRetreat';
import type {
    PaginatedData,
    Retreat,
    RetreatFilters,
    RetreatUrls,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface RetreatIndexProps {
    retreats: PaginatedData<Retreat>;
    totalRetreats: number;
    totalActive: number;
    totalOngoing: number;
    totalHidden: number;
    totalDeleted: number;
    filters: RetreatFilters;
    urls: RetreatUrls & { create: string };
}

const RetreatStats = lazy(
    () => import('@/features/admin/retreat/components/RetreatStats'),
);

const RetreatTable = lazy(
    () => import('@/features/admin/retreat/components/RetreatTable'),
);

export default function RetreatIndex({
    retreats,
    totalRetreats,
    totalActive,
    totalOngoing,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: RetreatIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useRetreat({
        filters,
        indexUrl: urls.index,
        currentPage: retreats.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.retreatsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.retreatTitle')}
                    description={t('pageHeader.retreatDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreat') },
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
                    <RetreatStats
                    locale={locale}
                    totalRetreats={totalRetreats}
                    totalActive={totalActive}
                    totalOngoing={totalOngoing}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeleted}
                />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <RetreatTable
                        retreats={retreats}
                        filters={filters}
                        locale={locale}
                        search={index.search}
                        fetching={index.fetching}
                        hasActiveFilters={index.hasActiveFilters}
                        onSearchChange={index.setSearch}
                        onSearch={index.searchRetreats}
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
