import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useVolunteerAssignment } from '@/features/admin/volunteer-assignments/hooks';
import type { VolunteerAssignmentIndexProps } from '@/features/admin/volunteer-assignments/types';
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

const VolunteerAssignmentStats = lazy(
    () =>
        import(
            '@/features/admin/volunteer-assignments/components/VolunteerAssignmentStats'
        ),
);
const VolunteerAssignmentTable = lazy(
    () =>
        import(
            '@/features/admin/volunteer-assignments/components/VolunteerAssignmentTable'
        ),
);

export default function VolunteerAssignmentsIndex({
    items,
    filters,
    stats,
    urls,
}: VolunteerAssignmentIndexProps) {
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
    } = useVolunteerAssignment(urls.index, filters);

    return (
        <AdminLayout title={t('pageHeader.volunteerAssignmentsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerAssignmentsTitle')}
                    description={t(
                        'pageHeader.volunteerAssignmentsDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerAssignments',
                            ),
                        },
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
                    <VolunteerAssignmentStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <VolunteerAssignmentTable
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
