import { lazy } from 'react';

import { useExportTemplate } from '@/features/admin/export-templates/hooks';
import type { ExportTemplateIndexProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader, SectionCard } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';

const ExportTemplateStats = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateStats'
        ),
);

const ExportTemplateTable = lazy(
    () =>
        import(
            '@/features/admin/export-templates/components/ExportTemplateTable'
        ),
);

export default function IndexPage({
    items,
    filters,
    stats,
    urls,
}: ExportTemplateIndexProps) {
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
    } = useExportTemplate({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.exportTemplatesTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.exportTemplatesTitle')}
                    description={t('pageHeader.exportTemplatesDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.exportTemplates') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <ExportTemplateStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <ExportTemplateTable
                            items={items}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
