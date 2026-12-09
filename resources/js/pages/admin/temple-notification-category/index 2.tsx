import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import NotificationCategoryTable from '@/features/admin/temple-notification-category/components/NotificationCategoryTable';
import TempleNotificationCategoryStats from '@/features/admin/temple-notification-category/components/TempleNotificationCategoryStats';
import useTempleNotificationCategory from '@/features/admin/temple-notification-category/hooks/useTempleNotificationCategory';
import type {
    NotificationCategory,
    NotificationCategoryFilters,
    NotificationCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-notification-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface NotificationCategoryIndexProps {
    categories: PaginatedData<NotificationCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: NotificationCategoryFilters;
    urls: NotificationCategoryUrls & { create: string };
}

export default function NotificationCategoryIndex({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: NotificationCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleNotificationCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.notificationsCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationCategoryTitle')}
                    description={t('pageHeader.templeNotificationCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.notificationCategories') },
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

                <TempleNotificationCategoryStats
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <NotificationCategoryTable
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
