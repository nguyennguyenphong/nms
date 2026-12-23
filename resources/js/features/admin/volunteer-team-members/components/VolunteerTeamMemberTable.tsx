import type { DataTableSortStatus } from 'mantine-datatable';

import {
    VOLUNTEER_TEAM_MEMBER_ACCESSOR_TO_QUERY,
    VOLUNTEER_TEAM_MEMBER_QUERY_TO_ACCESSOR,
} from '@/features/admin/volunteer-team-members/constants';
import {
    useVolunteerTeamMemberAdditionalColumns,
    useVolunteerTeamMemberColumns,
} from '@/features/admin/volunteer-team-members/hooks';
import type { VolunteerTeamMemberItem } from '@/features/admin/volunteer-team-members/types';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import type { ResourcePaginatedData } from '@/shared/ui/crud/AdminResourceTable';
import DataTable from '@/shared/ui/data-display/DataTable';
import { useSystemFormat } from '@/shared/utils/systemFormat';

interface VolunteerTeamMemberTableProps {
    items: ResourcePaginatedData<VolunteerTeamMemberItem>;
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

export default function VolunteerTeamMemberTable({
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
}: VolunteerTeamMemberTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const columns = useVolunteerTeamMemberColumns(
        items.current_page,
        items.per_page,
    );
    const additionalColumns = useVolunteerTeamMemberAdditionalColumns();

    const sortStatus: DataTableSortStatus<VolunteerTeamMemberItem> = {
        columnAccessor:
            VOLUNTEER_TEAM_MEMBER_QUERY_TO_ACCESSOR[
                filters.sortBy ?? 'updatedAt'
            ] ?? 'updated_at',
        direction: filters.sortDir ?? 'desc',
    };

    return (
        <DataTable
            columns={columns}
            records={items.data}
            idAccessor="id"
            storeColumnsKey="admin-volunteer-team-members-columns-v2"
            minWidth={720}
            fetching={fetching}
            emptyTitle={t('volunteerTeamMembers.emptyTitle')}
            emptyDescription={t('volunteerTeamMembers.emptyDescription')}
            search={{
                value: search,
                label: t('volunteerTeamMembers.searchLabel'),
                placeholder: t('volunteerTeamMembers.searchPlaceholder'),
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch: onSearchSubmit,
            }}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onResetFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={(status) => {
                const rawSortBy = status.sortKey ?? status.columnAccessor;
                if (typeof rawSortBy === 'string') {
                    const mapped =
                        VOLUNTEER_TEAM_MEMBER_ACCESSOR_TO_QUERY[rawSortBy] ??
                        rawSortBy;
                    onSortChange(mapped, status.direction);
                }
            }}
            pagination={{
                page: items.current_page,
                onPageChange,
                totalRecords: items.total,
                recordsPerPage: items.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel: t('templeEvent.perPage'),
                paginationText: ({ from, to, totalRecords }) =>
                    `${numberFormat.format(from)} - ${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
            }}
        />
    );
}
