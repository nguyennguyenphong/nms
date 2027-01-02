import { Grid } from '@mantine/core';

import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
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
import AdminResourceTable from '@/shared/ui/crud/AdminResourceTable';
import SelectField from '@/shared/ui/forms/SelectField';

interface SecurityLogTableProps {
    logs: PaginatedData<SecurityLogItem>;
    filters: SecurityLogFilters;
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
    const columns = useSecurityLogColumns();
    const additionalColumns = useSecurityLogAdditionalColumns();

    return (
        <AdminResourceTable<SecurityLogItem>
            storeColumnsKey="admin-security-logs-columns-v2"
            items={logs}
            filters={filters}
            columns={columns}
            extraAdditionalColumns={additionalColumns}
            extraFilters={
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
            }
            queryToAccessor={QUERY_TO_COLUMN_ACCESSOR}
            accessorToQuery={SORT_ACCESSOR_TO_QUERY}
            defaultSortBy={DEFAULT_SORT_BY}
            defaultSortDir={DEFAULT_SORT_DIR}
            minWidth={860}
            showCreatedAtColumn={false}
            showUpdatedAtColumn={false}
            emptyTitle={t('securityLog.table.emptyTitle')}
            emptyDescription={t('securityLog.table.emptyDescription')}
            searchLabel={t('securityLog.table.search')}
            searchPlaceholder={t('securityLog.table.placeholderSearch')}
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
