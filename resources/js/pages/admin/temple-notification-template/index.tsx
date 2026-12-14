import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import TemplateTable from '@/features/admin/temple-notification-template/components/TemplateTable';
import TempleNotificationTemplateStats from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateStats';
import { useTempleNotificationTemplate } from '@/features/admin/temple-notification-template/hooks';
import type {
    PaginatedData,
    TemplateFilters,
    TemplateUrls,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNotificationTemplateIndexProps {
    templates: PaginatedData<TempleNotificationTemplate>;
    totalTemplates: number;
    totalActive: number;
    totalInactive: number;
    totalDeleted: number;
    filters: TemplateFilters;
    urls: TemplateUrls & { create: string };
}

export default function TempleNotificationTemplateIndex({
    templates,
    totalTemplates,
    totalActive,
    totalInactive,
    totalDeleted,
    filters,
    urls,
}: TempleNotificationTemplateIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchTemplates,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
    } = useTempleNotificationTemplate({
        filters,
        indexUrl: urls.index,
        currentPage: templates.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.notificationsTemplates')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationTemplateTitle')}
                    description={t('pageHeader.templeNotificationTemplateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNotificationTemplate') },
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

                <TempleNotificationTemplateStats
                    totalTemplates={totalTemplates}
                    totalActive={totalActive}
                    totalInactive={totalInactive}
                    totalDeleted={totalDeleted}
                />

                <SectionCard padding="md">
                    <TemplateTable
                        templates={templates}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchTemplates}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={changePage}
                        onRecordsPerPageChange={changeRecordsPerPage}
                        onEdit={navigateToDetail}
                        onDelete={navigateToDelete}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
