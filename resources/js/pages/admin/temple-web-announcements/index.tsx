import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleWebAnnouncement } from '@/features/admin/temple-web-announcements/hooks';
import type { TempleWebAnnouncementIndexProps } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppButton, AppStack, LazySection, PageHeader } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const TempleWebAnnouncementStats = lazy(
    () =>
        import(
            '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementStats'
        ),
);
const TempleWebAnnouncementTable = lazy(
    () =>
        import(
            '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementTable'
        ),
);

export default function TempleWebAnnouncementsIndex({
    items,
    filters,
    stats,
    statusOptions,
    audienceTypeOptions,
    announcementTypeOptions,
    urls,
}: TempleWebAnnouncementIndexProps) {
    const { t } = useTranslation();
    const {
        search,
        fetching,
        hasActiveFilters,
        setSearch,
        setFilterValue,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useTempleWebAnnouncement(urls.index, filters);

    return (
        <AdminLayout title={t('pageHeader.templeWebAnnouncementsTitle')}>
            <AppStack gap="md">
                <PageHeader
                    title={t('pageHeader.templeWebAnnouncementsTitle')}
                    description={t(
                        'pageHeader.templeWebAnnouncementsDescription',
                    )}
                    breadcrumbs={[
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeWebAnnouncements',
                            ),
                        },
                    ]}
                    actions={
                        <AppButton
                            leftSection={<Icon name="plus" size={16} />}
                            onClick={() => router.visit(urls.create)}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <LazySection height={108}>
                    <TempleWebAnnouncementStats stats={stats} />
                </LazySection>

                <LazySection height={360}>
                    <TempleWebAnnouncementTable
                        items={items}
                        filters={filters}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        statusOptions={statusOptions}
                        audienceTypeOptions={audienceTypeOptions}
                        announcementTypeOptions={announcementTypeOptions}
                        onFilterChange={setFilterValue}
                        onSearchChange={setSearch}
                        onSearchSubmit={handleSearchSubmit}
                        onResetFilters={handleResetFilters}
                        onSortChange={handleSortChange}
                        onRecordsPerPageChange={handleRecordsPerPageChange}
                        onPageChange={handlePageChange}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
