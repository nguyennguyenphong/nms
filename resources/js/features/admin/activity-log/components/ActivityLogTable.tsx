import { Grid } from '@mantine/core';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';
import SelectField from '@/shared/ui/forms/SelectField';

interface ActivityLogTableProps {
    logs: PaginatedData<ActivityLogItem>;
    filters: ActivityLogFilters;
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
    const columns = useActivityLogColumns();
    const additionalColumns = useActivityLogAdditionalColumns();

    return (
        <AdminResourceTable<ActivityLogItem>
            storeColumnsKey="admin-activity-logs-columns-v2"
            items={logs}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            extraFilters={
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
                            clearable
                            label={t('activityLog.fields.severity')}
                            placeholder={t(
                                'activityLog.filters.allSeverities',
                            )}
                            data={severityOptions}
                            value={filters.severity ?? null}
                            onChange={onSeverityFilterChange}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, sm: 4 }}>
                        <SelectField
                            clearable
                            label={t('activityLog.fields.status')}
                            placeholder={t('activityLog.filters.allStatuses')}
                            data={statusOptions}
                            value={filters.status ?? null}
                            onChange={onStatusFilterChange}
                        />
                    </Grid.Col>
                </Grid>
            }
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={860}
            showCreatedAtColumn={false}
            showUpdatedAtColumn={false}
            emptyTitle={t('activityLog.table.emptyTitle')}
            emptyDescription={t('activityLog.table.emptyDescription')}
            searchLabel={t('activityLog.table.search')}
            searchPlaceholder={t('activityLog.table.placeholderSearch')}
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
