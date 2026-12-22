import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useVolunteerTeam } from '@/features/admin/volunteer-teams/hooks';
import type { VolunteerTeamIndexProps } from '@/features/admin/volunteer-teams/types';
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

const VolunteerTeamStats = lazy(
    () =>
        import(
            '@/features/admin/volunteer-teams/components/VolunteerTeamStats'
        ),
);
const VolunteerTeamTable = lazy(
    () =>
        import(
            '@/features/admin/volunteer-teams/components/VolunteerTeamTable'
        ),
);

export default function VolunteerTeamsIndex({
    items,
    filters,
    stats,
    urls,
}: VolunteerTeamIndexProps) {
    const { t } = useTranslation();
    const {
        search,
        fetching,
        hasActiveFilters,
        setSearch,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useVolunteerTeam(urls.index, filters);

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerTeamsTitle')}
                    description={t('pageHeader.volunteerTeamsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.volunteerTeams') },
                    ]}
                    actions={
                        <AppButton
                            leftSection={<Icon name="plus" size={17} />}
                            onClick={() => router.visit(urls.create)}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <LazySection height={104}>
                    <VolunteerTeamStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <VolunteerTeamTable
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
