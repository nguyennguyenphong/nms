import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useVolunteerTeamMember } from '@/features/admin/volunteer-team-members/hooks';
import type { VolunteerTeamMemberIndexProps } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AppButton,
    AppGroup,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const VolunteerTeamMemberStats = lazy(
    () =>
        import(
            '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberStats'
        ),
);
const VolunteerTeamMemberTable = lazy(
    () =>
        import(
            '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberTable'
        ),
);

export default function VolunteerTeamMembersIndex({
    items,
    filters,
    stats,
    urls,
}: VolunteerTeamMemberIndexProps) {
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
    } = useVolunteerTeamMember(urls.index, filters);

    return (
        <AdminLayout title={t('pageHeader.volunteerTeamMembersTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.volunteerTeamMembersTitle')}
                    description={t(
                        'pageHeader.volunteerTeamMembersDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.volunteerTeamMembers',
                            ),
                        },
                    ]}
                    actions={
                        <AppGroup gap="sm">
                            {urls.exportExcel && (
                                <AppButton
                                    variant="light"
                                    color="green"
                                    leftSection={
                                        <Icon name="download" size={17} />
                                    }
                                    onClick={() => {
                                        const params = new URLSearchParams();
                                        if (search.trim()) {
                                            params.set('search', search.trim());
                                        }
                                        if (filters.sortBy) {
                                            params.set(
                                                'sortBy',
                                                filters.sortBy,
                                            );
                                        }
                                        if (filters.sortDir) {
                                            params.set(
                                                'sortDir',
                                                filters.sortDir,
                                            );
                                        }
                                        const qs = params.toString();
                                        window.location.assign(
                                            qs
                                                ? `${urls.exportExcel}?${qs}`
                                                : urls.exportExcel!,
                                        );
                                    }}
                                >
                                    {t('volunteerTeamMembers.exportExcel')}
                                </AppButton>
                            )}
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        </AppGroup>
                    }
                />

                <LazySection height={104}>
                    <VolunteerTeamMemberStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <VolunteerTeamMemberTable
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
