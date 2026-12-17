import { Grid, Stack } from '@mantine/core';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import type { DataTableSortStatus } from 'mantine-datatable';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/activity-log/constants';
import {
    useActivityLogAdditionalColumns,
    useActivityLogColumns,
} from '@/features/admin/activity-log/hooks';
import type {
    ActivityLogFilters,
    ActivityLogItem,
    PaginatedData,
    SelectOption,
    SortDirection,
} from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';
import SelectField from '@/shared/ui/forms/SelectField';

interface ActivityLogTableProps {
    logs: PaginatedData<ActivityLogItem>;
    filters: ActivityLogFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    actionOptions: SelectOption[];
    severityOptions: SelectOption[];
    statusOptions: SelectOption[];
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onActionFilterChange: (value: string | null) => void;
    onSeverityFilterChange: (value: string | null) => void;
    onStatusFilterChange: (value: string | null) => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: SortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function ActivityLogTable({
    logs,
    filters,
    locale: _locale,
    search,
    fetching,
    hasActiveFilters,
    actionOptions,
    severityOptions,
    statusOptions,
    onSearchChange,
    onSearchSubmit,
    onActionFilterChange,
    onSeverityFilterChange,
    onStatusFilterChange,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: ActivityLogTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? logs.per_page ?? 10;
    const page = filters.page ?? logs.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'created_at';
    const sortStatus: DataTableSortStatus<ActivityLogItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = useActivityLogColumns({ page, perPage });
    const additionalColumns = useActivityLogAdditionalColumns();

    return (
        <Stack gap="md">
            <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        clearable
                        label={t('activityLog.fields.action')}
                        placeholder={t('activityLog.filters.allActions')}
                        data={actionOptions}
                        value={filters.action ?? null}
                        onChange={onActionFilterChange}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        label={t('activityLog.fields.severity')}
                        placeholder={t('activityLog.filters.allSeverities')}
                        data={severityOptions}
                        value={filters.severity ?? null}
                        onChange={onSeverityFilterChange}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        label={t('activityLog.fields.status')}
                        placeholder={t('activityLog.filters.allStatuses')}
                        data={statusOptions}
                        value={filters.status ?? null}
                        onChange={onStatusFilterChange}
                    />
                </Grid.Col>
            </Grid>

            <DataTable<ActivityLogItem>
                storeColumnsKey="admin-activity-logs-columns-v2"
                records={logs.data}
                columns={columns}
                idAccessor="id"
                minWidth={860}
                fetching={fetching}
                emptyTitle={t('activityLog.table.emptyTitle')}
                emptyDescription={t('activityLog.table.emptyDescription')}
                search={{
                    value: search,
                    label: t('activityLog.table.search'),
                    placeholder: t('activityLog.table.placeholderSearch'),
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
                onSortStatusChange={(nextStatus) => {
                    const mapped =
                        SORT_ACCESSOR_TO_QUERY[String(nextStatus.columnAccessor)] ??
                        DEFAULT_SORT_BY;
                    onSortChange(mapped, nextStatus.direction);
                }}
                pagination={{
                    page: logs.current_page,
                    onPageChange,
                    totalRecords: logs.total,
                    recordsPerPage: logs.per_page,
                    onRecordsPerPageChange,
                    recordsPerPageOptions: [...PER_PAGE_OPTIONS],
                    paginationText: ({ from, to, totalRecords }) =>
                        `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
                }}
            />
        </Stack>
    );
}
