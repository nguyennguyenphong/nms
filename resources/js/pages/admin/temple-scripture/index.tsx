import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import ScriptureTable from '@/features/admin/temple-scripture/components/ScriptureTable';
import TempleScriptureStats from '@/features/admin/temple-scripture/components/TempleScriptureStats';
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
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureIndexProps {
    scriptures: PaginatedData<TempleScripture>;
    stats: TempleScriptureStatsData;
    filters: TempleScriptureFilters;
    urls: TempleScriptureUrls & { create: string };
}

export default function TempleScriptureIndex({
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
            <Stack gap="md">
                <PageHeader
                    title={t('templeScripture.pageTitle')}
                    description={t('templeScripture.pageDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb') },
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

                <TempleScriptureStats stats={stats} />

                <SectionCard padding="md">
                    <ScriptureTable
                        scriptures={scriptures}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={() => searchScriptures()}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
