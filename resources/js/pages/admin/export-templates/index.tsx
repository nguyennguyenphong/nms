import { lazy } from 'react';

import { useExportTemplate } from '@/features/admin/export-templates/hooks';
import type { ExportTemplateIndexProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AppButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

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

export default function ExportTemplateIndex({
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
        handleCreate,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useExportTemplate({
        indexUrl: urls.index,
        createUrl: urls.create,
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
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={handleCreate}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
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
