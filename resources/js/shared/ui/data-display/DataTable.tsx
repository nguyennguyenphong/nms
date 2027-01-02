import { Stack } from '@mantine/core';
import { type Key, type ReactNode, useMemo } from 'react';
import {
    DataTable as MantineDataTable,
    useDataTableColumns,
    type DataTableColumn as MantineDataTableColumn,
    type DataTableSortStatus,
} from 'mantine-datatable';
import clsx from 'clsx';

import DataTableToolbar, {
    type DataTableColumnVisibility,
    type DataTableSearch,
} from '@/shared/ui/data-display/DataTableToolbar';
import EmptyState from '@/shared/ui/feedback/EmptyState';

export type DataTableColumn<Row> = MantineDataTableColumn<Row>;

export interface DataTablePagination {
    page: number;
    onPageChange: (page: number) => void;
    totalRecords: number;
    recordsPerPage: number;
    onRecordsPerPageChange: (recordsPerPage: number) => void;
    recordsPerPageOptions: number[];
    recordsPerPageLabel?: string;
    paginationText?: (params: {
        from: number;
        to: number;
        totalRecords: number;
    }) => ReactNode;
}

export interface DataTableColumnVisibilityConfig<Row>
    extends DataTableColumnVisibility {
    columns?: DataTableColumn<Row>[];
}

interface DataTableBaseProps<Row> {
    columns: DataTableColumn<Row>[];
    records: Row[];
    idAccessor?: keyof Row | (string & NonNullable<unknown>) | ((record: Row) => Key);
    storeColumnsKey?: string;
    minHeight?: string | number;
    minWidth?: number;
    fetching?: boolean;
    isLoading?: boolean;
    emptyTitle: string;
    emptyDescription?: string;
    search?: DataTableSearch;
    extraFilters?: ReactNode;
    hasActiveFilters?: boolean;
    clearFiltersLabel?: string;
    onClearFilters?: () => void;
    columnVisibility?: DataTableColumnVisibilityConfig<Row>;
    pagination?: DataTablePagination;
    className?: string;
}

type DataTableSortProps<Row> =
    | {
          sortStatus?: never;
          onSortStatusChange?: never;
      }
    | {
          sortStatus: DataTableSortStatus<Row>;
          onSortStatusChange: (sortStatus: DataTableSortStatus<Row>) => void;
      };

export type DataTableProps<Row> = DataTableBaseProps<Row> & DataTableSortProps<Row>;

export default function DataTable<Row>({
    columns,
    records,
    idAccessor,
    storeColumnsKey,
    minHeight = 200,
    minWidth = 640,
    fetching = false,
    isLoading = false,
    emptyTitle,
    emptyDescription,
    search,
    extraFilters,
    hasActiveFilters = false,
    clearFiltersLabel,
    onClearFilters,
    columnVisibility,
    pagination,
    className,
    ...sortProps
}: DataTableProps<Row>) {
    const resolvedStoreKey = storeColumnsKey ?? 'admin-datatable-columns';
    const visibilityColumns = columnVisibility?.columns;
    const tableColumns = useMemo(() => {
        const rawColumns = visibilityColumns
            ? [...columns, ...visibilityColumns]
            : columns;

        return rawColumns.map((column) => ({
            ...column,
            resizable: column.resizable ?? column.accessor !== 'actions',
        }));
    }, [visibilityColumns, columns]);
    const columnLabels = useMemo(
        () =>
            Object.fromEntries(
                tableColumns.map((column) => [
                    String(column.accessor),
                    column.title ?? String(column.accessor),
                ]),
            ),
        [tableColumns],
    );
    const {
        effectiveColumns,
        columnsToggle,
        setColumnsToggle,
        resetColumnsToggle,
    } = useDataTableColumns({
        key: resolvedStoreKey,
        columns: tableColumns,
    });

    const tableProps = {
        columns: effectiveColumns,
        storeColumnsKey: resolvedStoreKey,
        independentColumnResizing: true,
        records,
        idAccessor,
        minHeight,
        scrollAreaProps: {
            type: 'auto' as const,
            scrollbarSize: 8,
            offsetScrollbars: 'x' as const,
        },
        styles: {
            root: {
                width: '100%',
                maxWidth: '100%',
                overflowX: 'auto' as const,
            },
            table: {
                minWidth: `max(100%, ${minWidth}px)`,
            },
            header: {
                whiteSpace: 'nowrap' as const,
            },
        },
        withTableBorder: false,
        borderRadius: 'md' as const,
        highlightOnHover: true,
        fetching: fetching || isLoading,
        className: clsx(className, (fetching || isLoading) && 'opacity-70'),
        noRecordsText: emptyTitle,
        emptyState: (
            <EmptyState
                title={emptyTitle}
                description={emptyDescription}
            />
        ),
        ...sortProps,
    };

    return (
        <Stack gap="md" w="100%" miw={0} className="min-w-0 max-w-full" aria-busy={fetching || isLoading}>
            {(search || columnVisibility || extraFilters) && (
                <DataTableToolbar
                    search={search}
                    extraFilters={extraFilters}
                    hasActiveFilters={hasActiveFilters}
                    clearFiltersLabel={clearFiltersLabel}
                    onClearFilters={onClearFilters}
                    columnVisibility={columnVisibility && {
                        ...columnVisibility,
                        labels: {
                            ...columnLabels,
                            ...columnVisibility.labels,
                        },
                    }}
                    columnsToggle={columnsToggle}
                    onToggleColumn={(accessor, toggled) => {
                        setColumnsToggle(
                            columnsToggle.map((column) =>
                                column.accessor === accessor
                                    ? { ...column, toggled }
                                    : column,
                            ),
                        );
                    }}
                    onResetColumns={resetColumnsToggle}
                    fetching={fetching || isLoading}
                />
            )}

            {pagination ? (
                <MantineDataTable
                    {...tableProps}
                    page={pagination.page}
                    onPageChange={pagination.onPageChange}
                    totalRecords={pagination.totalRecords}
                    recordsPerPage={pagination.recordsPerPage}
                    onRecordsPerPageChange={pagination.onRecordsPerPageChange}
                    recordsPerPageOptions={pagination.recordsPerPageOptions}
                    recordsPerPageLabel={pagination.recordsPerPageLabel}
                    paginationWithEdges
                    paginationWithControls
                    paginationText={pagination.paginationText}
                />
            ) : (
                <MantineDataTable {...tableProps} />
            )}
        </Stack>
    );
}
