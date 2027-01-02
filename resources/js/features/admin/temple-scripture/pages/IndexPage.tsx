import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleScripture } from '@/features/admin/temple-scripture/hooks';
import type {
    PaginatedData,
    TempleScripture,
    TempleScriptureFilters,
    TempleScriptureStats as TempleScriptureStatsData,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

export interface TempleScriptureIndexProps {
    scriptures: PaginatedData<TempleScripture>;
    stats: TempleScriptureStatsData;
    filters: TempleScriptureFilters;
    urls: TempleScriptureUrls & { create?: string };
}

const TempleScriptureStats = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture/components/TempleScriptureStats'
        ),
);

const ScriptureTable = lazy(
    () =>
        import('@/features/admin/temple-scripture/components/ScriptureTable'),
);

export default function TempleScriptureIndexPage({
    scriptures,
    stats,
    filters,
    urls,
}: TempleScriptureIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchScriptures,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useTempleScripture({
        filters,
        indexUrl: urls.index,
        currentPage: scriptures.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.scripturesList')}>
            <AppStack>
                <PageHeader
                    title={t('templeScripture.pageTitle')}
                    description={t('templeScripture.pageDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleScriptureStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <ScriptureTable
                            scriptures={scriptures}
                            filters={filters}
                            locale={locale}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearch={searchScriptures}
                            onClearFilters={resetFilters}
                            onSortChange={changeSort}
                            onPageChange={(page) =>
                                visitIndex({ page }, false)
                            }
                            onRecordsPerPageChange={changeRecordsPerPage}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
