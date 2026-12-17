import { Grid, Stack } from '@mantine/core';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import type { DataTableSortStatus } from 'mantine-datatable';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
    QUERY_TO_COLUMN_ACCESSOR,
    SORT_ACCESSOR_TO_QUERY,
} from '@/features/admin/security-log/constants';
import {
    useSecurityLogAdditionalColumns,
    useSecurityLogColumns,
} from '@/features/admin/security-log/hooks';
import type {
    PaginatedData,
    SecurityLogFilters,
    SecurityLogItem,
    SelectOption,
    SortDirection,
} from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import DataTable from '@/shared/ui/data-display/DataTable';
import SelectField from '@/shared/ui/forms/SelectField';

interface SecurityLogTableProps {
    logs: PaginatedData<SecurityLogItem>;
    filters: SecurityLogFilters;
    locale: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    eventTypeOptions: SelectOption[];
    severityOptions: SelectOption[];
    statusOptions: SelectOption[];
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onEventTypeFilterChange: (value: string | null) => void;
    onSeverityFilterChange: (value: string | null) => void;
    onStatusFilterChange: (value: string | null) => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: SortDirection) => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

export default function SecurityLogTable({
    logs,
    filters,
    locale: _locale,
    search,
    fetching,
    hasActiveFilters,
    eventTypeOptions,
    severityOptions,
    statusOptions,
    onSearchChange,
    onSearchSubmit,
    onEventTypeFilterChange,
    onSeverityFilterChange,
    onStatusFilterChange,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: SecurityLogTableProps) {
    const { t } = useTranslation();
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? logs.per_page ?? 10;
    const page = filters.page ?? logs.current_page ?? 1;

    const columnAccessor =
        QUERY_TO_COLUMN_ACCESSOR[filters.sortBy ?? DEFAULT_SORT_BY] ?? 'id';
    const sortStatus: DataTableSortStatus<SecurityLogItem> = {
        columnAccessor,
        direction: filters.sortDir ?? DEFAULT_SORT_DIR,
    };

    const columns = useSecurityLogColumns({ page, perPage });
    const additionalColumns = useSecurityLogAdditionalColumns();

    return (
        <Stack gap="md">
            <Grid>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        clearable
                        label={t('securityLog.fields.eventType')}
                        placeholder={t('securityLog.filters.allEventTypes')}
                        data={eventTypeOptions}
                        value={filters.eventType ?? null}
                        onChange={onEventTypeFilterChange}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        clearable
                        label={t('securityLog.fields.severity')}
                        placeholder={t('securityLog.filters.allSeverities')}
                        data={severityOptions}
                        value={filters.severity ?? null}
                        onChange={onSeverityFilterChange}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, sm: 4 }}>
                    <SelectField
                        clearable
                        label={t('securityLog.fields.status')}
                        placeholder={t('securityLog.filters.allStatuses')}
                        data={statusOptions}
                        value={filters.status ?? null}
                        onChange={onStatusFilterChange}
                    />
                </Grid.Col>
            </Grid>

            <DataTable<SecurityLogItem>
                storeColumnsKey="admin-security-logs-columns-v2"
                records={logs.data}
                columns={columns}
                idAccessor="id"
                minWidth={860}
                fetching={fetching}
                emptyTitle={t('securityLog.table.emptyTitle')}
                emptyDescription={t('securityLog.table.emptyDescription')}
                search={{
                    value: search,
                    label: t('securityLog.table.search'),
                    placeholder: t('securityLog.table.placeholderSearch'),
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
