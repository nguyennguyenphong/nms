import { router } from '@inertiajs/react';

import {
    VOLUNTEER_TEAM_ACCESSOR_TO_QUERY,
    VOLUNTEER_TEAM_QUERY_TO_ACCESSOR,
} from '@/features/admin/volunteer-teams/constants';
import {
    useVolunteerTeamAdditionalColumns,
    useVolunteerTeamColumns,
} from '@/features/admin/volunteer-teams/hooks';
import type { VolunteerTeamItem } from '@/features/admin/volunteer-teams/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface VolunteerTeamTableProps {
    items: ResourcePaginatedData<VolunteerTeamItem>;
    filters: BaseResourceFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, sortDir: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (perPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function VolunteerTeamTable({
    items,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: VolunteerTeamTableProps) {
    const { t } = useTranslation();
    const columns = useVolunteerTeamColumns();
    const additionalColumns = useVolunteerTeamAdditionalColumns();

    return (
        <AdminResourceTable<VolunteerTeamItem>
            storeColumnsKey="admin-volunteer-teams-columns-v2"
            items={items}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            queryToAccessor={VOLUNTEER_TEAM_QUERY_TO_ACCESSOR}
            accessorToQuery={VOLUNTEER_TEAM_ACCESSOR_TO_QUERY}
            minWidth={720}
            defaultToggleUpdatedAt={false}
            recordsPerPageLabel={t('templeEvent.perPage')}
            onDelete={(record) => router.visit(record.urls.delete)}
            emptyTitle={t('volunteerTeams.emptyTitle')}
            emptyDescription={t('volunteerTeams.emptyDescription')}
            searchLabel={t('volunteerTeams.searchLabel')}
            searchPlaceholder={t('volunteerTeams.searchPlaceholder')}
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
