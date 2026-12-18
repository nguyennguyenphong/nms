import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import useTempleEventCategory from '@/features/admin/temple-event-category/hooks/useTempleEventCategory';
import type {
    EventCategory,
    EventCategoryFilters,
    EventCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EventCategoryIndexProps {
    categories: PaginatedData<EventCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: EventCategoryFilters;
    urls: EventCategoryUrls & { create: string };
}

const TempleEventCategoryStats = lazy(
    () => import('@/features/admin/temple-event-category/components/TempleEventCategoryStats'),
);

const EventCategoryTable = lazy(
    () => import('@/features/admin/temple-event-category/components/EventCategoryTable'),
);

export default function EventCategoryIndex({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: EventCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleEventCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.eventCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventCategoryTitle')}
                    description={t('pageHeader.templeEventCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.eventCategories') },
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
                    <TempleEventCategoryStats
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <EventCategoryTable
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
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
