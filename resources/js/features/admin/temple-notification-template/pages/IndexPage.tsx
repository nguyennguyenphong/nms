import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleNotificationTemplate } from '@/features/admin/temple-notification-template/hooks';
import type {
    PaginatedData,
    TemplateFilters,
    TemplateUrls,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

export interface TempleNotificationTemplateIndexProps {
    templates: PaginatedData<TempleNotificationTemplate>;
    totalTemplates: number;
    totalActive: number;
    totalInactive: number;
    totalDeleted: number;
    filters: TemplateFilters;
    urls: TemplateUrls & { create?: string };
}

const TempleNotificationTemplateStats = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-template/components/TempleNotificationTemplateStats'
        ),
);

const TemplateTable = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-template/components/TemplateTable'
        ),
);

export default function TempleNotificationTemplateIndexPage({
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNotificationTemplateTitle')}
                    description={t(
                        'pageHeader.templeNotificationTemplateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationTemplate',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleNotificationTemplateStats
                        totalTemplates={totalTemplates}
                        totalActive={totalActive}
                        totalInactive={totalInactive}
                        totalDeleted={totalDeleted}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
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
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
