import { router } from '@inertiajs/react';
import AppGroup from '@/shared/ui/layout/AppGroup';
import type { DataTableSortStatus } from 'mantine-datatable';
import { memo, useCallback, useMemo } from 'react';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable, {
    type DataTableColumn,
} from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import { useSystemFormat } from '@/shared/utils/systemFormat';

export interface ResourcePaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface BaseResourceRecord {
    id: number | string;
    created_at?: string | null;
    updated_at?: string | null;
    urls: {
        show?: string | null;
        deleteConfirmation?: string | null;
    };
}

interface AdminResourceTableProps<T extends BaseResourceRecord> {
    storeColumnsKey: string;
    items: ResourcePaginatedData<T>;
    filters: BaseResourceFilters;
    columns: DataTableColumn<T>[];
    extraAdditionalColumns?: DataTableColumn<T>[];
    queryToAccessor: Record<string, string>;
    accessorToQuery: Record<string, string>;
    defaultSortBy?: string;
    defaultSortDir?: 'asc' | 'desc';
    emptyTitle: string;
    emptyDescription: string;
    hideDefaultActions?: boolean;
    searchLabel: string;
    searchPlaceholder: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

function AdminResourceTableComponent<T extends BaseResourceRecord>({
    storeColumnsKey,
    items,
    filters,
    columns,
    extraAdditionalColumns = [],
    queryToAccessor,
    accessorToQuery,
    defaultSortBy = 'updatedAt',
    defaultSortDir = 'desc',
    hideDefaultActions = false,
    emptyTitle,
    emptyDescription,
    searchLabel,
    searchPlaceholder,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: AdminResourceTableProps<T>) {
    const { t } = useTranslation();
    const { abilities, canRead, canUpdate, canDelete } = useAdminPermissions();
    const allowShowAction = abilities.resource === null || canRead || canUpdate;
    const allowDeleteAction = abilities.resource === null || canDelete;
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? items.per_page ?? 10;
    const page = filters.page ?? items.current_page ?? 1;

    const indexedColumns = useMemo<DataTableColumn<T>[]>(
        () => [
            {
                accessor: 'index',
                title: t('table.index'),
                width: 64,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            ...columns,
        ],
        [columns, page, perPage],
    );

    const additionalColumns = useMemo<DataTableColumn<T>[]>(
        () => [
            ...extraAdditionalColumns,
            {
                accessor: 'created_at',
                title: t('table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'updated_at',
                title: t('table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.updated_at || '—',
            },
            ...(hideDefaultActions || (!allowShowAction && !allowDeleteAction)
                ? []
                : [
                      {
                          accessor: 'actions',
                          title: t('table.actions'),
                          width: 110,
                          textAlign: 'center' as const,
                          toggleable: false,
                          render: (record: T) => (
                              <AppGroup gap="xs" justify="center" wrap="nowrap">
                                  {allowShowAction && record.urls.show ? (
                                      <AppTooltip label={t('actions.view')}>
                                          <AppActionIcon
                                              variant="light"
                                              color="blue"
                                              aria-label={t('actions.view')}
                                              onClick={() =>
                                                  router.visit(record.urls.show!)
                                              }
                                          >
                                              <Icon name="eye" size={16} />
                                          </AppActionIcon>
                                      </AppTooltip>
                                  ) : null}
                                  {allowDeleteAction && record.urls.deleteConfirmation ? (
                                      <AppTooltip label={t('actions.delete')}>
                                          <AppActionIcon
                                              variant="light"
                                              color="red"
                                              aria-label={t('actions.delete')}
                                              onClick={() =>
                                                  router.visit(
                                                      record.urls
                                                          .deleteConfirmation!,
                                                  )
                                              }
                                          >
                                              <Icon name="trash" size={16} />
                                          </AppActionIcon>
                                      </AppTooltip>
                                  ) : null}
                              </AppGroup>
                          ),
                      },
                  ]),
        ],
        [allowDeleteAction, allowShowAction, extraAdditionalColumns, hideDefaultActions, t],
    );

    const sortStatus: DataTableSortStatus<T> = {
        columnAccessor:
            queryToAccessor[filters.sortBy ?? defaultSortBy] ?? 'updated_at',
        direction: filters.sortDir ?? defaultSortDir,
    };

    const handleSortStatusChange = useCallback(
        (nextStatus: DataTableSortStatus<T>) => {
            const mapped =
                accessorToQuery[String(nextStatus.columnAccessor)] ??
                defaultSortBy;
            onSortChange(mapped, nextStatus.direction);
        },
        [accessorToQuery, defaultSortBy, onSortChange],
    );

    const paginationText = useCallback(
        ({
            from,
            to,
            totalRecords,
        }: {
            from: number;
            to: number;
            totalRecords: number;
        }) =>
            `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`,
        [numberFormat],
    );

    return (
        <DataTable<T>
            storeColumnsKey={storeColumnsKey}
            records={items.data}
            columns={indexedColumns}
            idAccessor="id"
            minWidth={780}
            fetching={fetching}
            emptyTitle={emptyTitle}
            emptyDescription={emptyDescription}
            search={{
                value: search,
                label: searchLabel,
                placeholder: searchPlaceholder,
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
            onSortStatusChange={handleSortStatusChange}
            pagination={{
                page: items.current_page,
                onPageChange,
                totalRecords: items.total,
                recordsPerPage: items.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                paginationText,
            }}
        />
    );
}

const AdminResourceTable = memo(
    AdminResourceTableComponent,
) as typeof AdminResourceTableComponent;

export default AdminResourceTable;
